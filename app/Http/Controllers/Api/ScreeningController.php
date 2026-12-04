<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitScreeningRequest;
use App\Models\CloseContact;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\ScreeningCategory;
use App\Models\ScreeningQuestion;
use App\Services\Screening\ScreeningEvaluationService;
use App\Services\Screening\ScreeningPersistenceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use RuntimeException;

class ScreeningController extends Controller
{
    protected ScreeningEvaluationService $evaluator;
    protected ScreeningPersistenceService $persistence;

    public function __construct(
        ScreeningEvaluationService $evaluator,
        ScreeningPersistenceService $persistence
    ) {
        $this->evaluator = $evaluator;
        $this->persistence = $persistence;
    }

    /**
     * GET /api/screening/categories
     */
    public function getAgeCategories()
    {
        $categories = ScreeningCategory::active()
            ->select('id', 'code', 'name', 'min_age', 'max_age', 'description')
            ->orderBy('min_age')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil daftar kategori usia.',
            'data'    => $categories,
        ]);
    }

    /**
     * GET|POST /api/screening/questions
     */
    public function getQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id'   => 'nullable|exists:screening_categories,id',
            'category_code' => 'nullable|string|exists:screening_categories,code',
            'age'           => 'nullable|integer|min:0|max:125',
        ], [
            'category_id.exists'   => 'Kategori usia yang dipilih tidak tersedia.',
            'category_code.exists' => 'Kode kategori usia tidak tersedia.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $category = null;
        if ($request->filled('category_id')) {
            $category = ScreeningCategory::active()->find($request->input('category_id'));
        } elseif ($request->filled('category_code')) {
            $category = ScreeningCategory::active()->where('code', $request->input('category_code'))->first();
        } elseif ($request->filled('age')) {
            $age = (int) $request->input('age');
            $code = $age < (int) config('screening.child_max_age_exclusive', 15) ? 'AGE_UNDER_15' : 'AGE_15_PLUS';
            $category = ScreeningCategory::active()->where('code', $code)->first();
        }

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => ['category_id' => ['Kategori usia harus diisi.']],
            ], 422);
        }

        $questions = ScreeningQuestion::with([
            'category:id,code,name,min_age,max_age',
            'subQuestions' => function ($query) {
                $query->active()
                    ->select('id', 'group_id', 'question_code', 'question', 'input_type', 'is_critical', 'is_required', 'ordering')
                    ->orderBy('ordering')
                    ->orderBy('id');
            },
        ])
            ->active()
            ->select('id', 'question_code', 'question', 'group', 'screening_category_id', 'ordering')
            ->where('screening_category_id', $category->id)
            ->whereNull('group_id')
            ->orderBy('ordering')
            ->orderBy('id')
            ->get();

        $formatted = $questions->map(function ($item) {
            return [
                'id'            => $item->id,
                'question_code' => $item->question_code,
                'category'      => $item->category ? $item->category->name : null,
                'category_code' => $item->category ? $item->category->code : null,
                'group'         => $item->group,
                'sub_questions' => $item->subQuestions->map(function ($sub) {
                    return [
                        'question_id'   => $sub->id,
                        'question_code' => $sub->question_code,
                        'question_text' => $sub->question,
                        'input_type'    => $sub->input_type,
                        'is_critical'   => (bool) $sub->is_critical,
                        'is_required'   => (bool) $sub->is_required,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil daftar pertanyaan.',
            'data'    => $formatted,
        ]);
    }

    /**
     * POST /api/screening/submit
     * Single Source of Truth endpoint requiring auth:sanctum + active middleware.
     */
    public function submitAnswers(SubmitScreeningRequest $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi diperlukan untuk mengirim skrining.',
            ], 401);
        }

        // Kader (officer_type_id = 4) cannot submit patient household self-screenings
        if (method_exists($user, 'isKader') && $user->isKader()) {
            return response()->json([
                'success' => false,
                'message' => 'Kader tidak memiliki wewenang mengirim skrining mandiri pasien.',
            ], 403);
        }

        if (!$request->isV2Payload()) {
            return $this->handleLegacySubmission($request, $user);
        }

        $payload = $request->safeV2Payload();
        $contact = CloseContact::with([
            'patient.village',
            'patient.subdistrict.district.province',
        ])->find($payload['close_contact_id']);

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota serumah tidak ditemukan.',
            ], 404);
        }

        // Ownership & Anti-IDOR authorization
        if ($user->user_type_id == 2) {
            $patient = Patient::where('user_id', $user->id)->first();
            if (!$patient || (int) $contact->patient_id !== (int) $patient->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki wewenang melakukan skrining untuk anggota serumah ini.',
                ], 403);
            }
        } elseif ($user->user_type_id == 3) {
            if (!$contact->patient || !$contact->patient->isAccessibleBy($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki wewenang mengakses anggota serumah ini.',
                ], 403);
            }
        }

        // Mandatory DOB verification from authoritative close_contacts DB record
        if (empty($contact->date_of_birth)) {
            return response()->json([
                'success' => false,
                'message' => 'Tanggal lahir anggota serumah wajib dilengkapi sebelum skrining.',
                'errors'  => [
                    'date_of_birth' => ['Tanggal lahir anggota serumah wajib dilengkapi sebelum skrining.'],
                ],
            ], 422);
        }

        $dobString = $contact->date_of_birth instanceof Carbon
            ? $contact->date_of_birth->format('Y-m-d')
            : Carbon::parse($contact->date_of_birth)->format('Y-m-d');

        try {
            $agePreview = $this->evaluator->calculateAgeFromDob($dobString);
            if ($this->evaluator->isPregnancyApplicable($contact->gender ?? 'L', $agePreview)
                && (!array_key_exists('is_pregnant', $payload['risk_factors']) || $payload['risk_factors']['is_pregnant'] === null)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors'  => [
                        'risk_factors.is_pregnant' => ['Status kehamilan wajib dipilih untuk anggota berjenis kelamin perempuan.'],
                    ],
                ], 422);
            }

            $eval = $this->evaluator->evaluate($payload, $dobString, $contact->gender ?? 'L');
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors'  => ['screening' => [$e->getMessage()]],
            ], 422);
        }

        try {
            $persisted = $this->persistence->persistV2(
                $user,
                $contact,
                $eval,
                $payload['idempotency_key'],
                $payload['notes']
            );
        } catch (RuntimeException $e) {
            if ($e->getCode() === 409) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 409);
            }
            throw $e;
        }

        /** @var Screening $screening */
        $screening = $persisted['screening'];
        $formatted = $this->persistence->formatScreeningDetail($screening);

        return response()->json([
            'success'                   => true,
            'message'                   => $persisted['idempotent_replay']
                ? 'Skrining telah diproses sebelumnya (idempoten).'
                : 'Skrining berhasil diproses dan tersimpan di database.',
            'idempotent_replay'         => $persisted['idempotent_replay'],
            'result'                    => $screening->screening_result,
            'screening_id'              => $screening->id,
            'screening_code'            => $screening->code,
            'screening_result'          => $screening->screening_result,
            'risk_level'                => $screening->risk_level,
            'status'                    => $screening->status,
            'matched_rule'              => $screening->matched_rule,
            'age_at_screening'          => $screening->age_at_screening,
            'age_category'              => $screening->age_category,
            'risk_factors_count'        => $screening->risk_factors_count,
            'additional_symptoms_count' => $screening->additional_symptoms_count,
            'bmi_value'                 => $screening->bmi_value,
            'screened_at'               => $formatted['screened_at'],
            'recommendation'            => $screening->recommendation,
            'data'                      => $formatted,
        ], 200);
    }

    /**
     * GET /api/screening/history
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi diperlukan untuk mengakses riwayat skrining.',
            ], 401);
        }

        $query = Screening::query()
            ->with(['category:id,code,name', 'closeContact:id,name,relationship', 'reviewer:id,name', 'answers']);

        if ($user->user_type_id == 2) {
            $patient = Patient::where('user_id', $user->id)->first();
            $patientId = $patient ? $patient->id : null;

            $query->where(function ($q) use ($user, $patientId) {
                $q->where('user_id', $user->id);
                if ($patientId) {
                    $q->orWhere('patient_id', $patientId);
                }
            });
        } elseif ($request->filled('patient_id')) {
            $targetPatient = Patient::find($request->input('patient_id'));
            if (!$targetPatient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pasien tidak ditemukan.',
                ], 404);
            }

            if (!$targetPatient->isAccessibleBy($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki wewenang mengakses data skrining pasien di luar wilayah binaan Anda.',
                ], 403);
            }

            $query->where('patient_id', $targetPatient->id);
        } else {
            $query->accessibleBy($user);
        }

        if ($request->filled('close_contact_id')) {
            $query->where('close_contact_id', (int) $request->input('close_contact_id'));
        }

        if ($request->filled('screening_result')) {
            $query->where('screening_result', $request->input('screening_result'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->input('risk_level'));
        }

        $query->orderByDesc('screened_at')->orderByDesc('id');

        $perPage = max(1, min(50, (int) $request->input('per_page', 15)));
        $screenings = $query->paginate($perPage);

        $items = collect($screenings->items())->map(function (Screening $screening) {
            return $this->persistence->formatScreeningDetail($screening);
        })->values();

        return response()->json([
            'success'      => true,
            'message'      => 'Riwayat skrining berhasil dimuat.',
            'data'         => $items,
            'total'        => $screenings->total(),
            'current_page' => $screenings->currentPage(),
            'last_page'    => $screenings->lastPage(),
        ], 200);
    }

    /**
     * GET /api/screening/detail/{id} & GET /api/screening/{id}
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi diperlukan untuk mengakses rincian data skrining.',
            ], 401);
        }

        $screening = Screening::with([
            'category',
            'answers',
            'closeContact:id,name,relationship,contact_code,date_of_birth',
            'reviewer:id,name',
        ])->find($id);

        if (!$screening) {
            return response()->json([
                'success' => false,
                'message' => 'Data skrining tidak ditemukan.',
            ], 404);
        }

        if (!$screening->isAccessibleBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang mengakses data skrining ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data skrining berhasil dimuat.',
            'data'    => $this->persistence->formatScreeningDetail($screening),
        ], 200);
    }

    /**
     * Controlled backward-compatibility adapter ONLY for legacy v1 answers-array clients.
     * Strict auth, ownership, and DB-derived identity remain enforced (zero spoofed client age/ids).
     */
    protected function handleLegacySubmission(SubmitScreeningRequest $request, $user)
    {
        $validated = $request->validated();
        $answers = collect($validated['answers']);
        $questionIds = $answers->pluck('question_id')->toArray();

        $patient = Patient::where('user_id', $user->id)->first();
        $contact = null;

        if ($request->filled('close_contact_id')) {
            $contact = CloseContact::with('patient.village', 'patient.subdistrict.district.province')
                ->find($validated['close_contact_id']);
            if (!$contact) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data anggota serumah tidak ditemukan.',
                ], 404);
            }

            if ($user->user_type_id == 2) {
                if (!$patient || (int) $contact->patient_id !== (int) $patient->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak memiliki wewenang melakukan skrining untuk anggota serumah ini.',
                    ], 403);
                }
            } elseif ($contact->patient && !$contact->patient->isAccessibleBy($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki wewenang mengakses anggota serumah ini.',
                ], 403);
            }
        } elseif ($user->user_type_id == 2) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota serumah wajib dipilih untuk skrining mandiri.',
            ], 422);
        }

        $questions = ScreeningQuestion::with('groupParent')->whereIn('id', $questionIds)->get()->keyBy('id');
        $totalScore = 0;
        $symptomsCount = 0;
        $hasCritical = false;

        foreach ($answers as $ans) {
            $q = $questions->get($ans['question_id']);
            if (!$q) {
                continue;
            }
            $val = (int) $ans['answer'];
            if ($val === 1) {
                $score = $q->is_critical ? 2 : 1;
                $totalScore += $score;
                if ($q->is_critical) {
                    $hasCritical = true;
                }
                $grp = $q->group ?: (optional($q->groupParent)->group ?: '');
                if (stripos($grp, 'gejala') !== false || $q->is_critical) {
                    $symptomsCount++;
                }
            }
        }

        if ($hasCritical || $totalScore >= 3) {
            $riskLevel = 'Risiko Tinggi';
            $recommendation = 'Anda memiliki indikasi gejala batuk/TB aktif. Segera lakukan pemeriksaan dahak/TCM di Puskesmas terdekat.';
            $status = 'Perlu Tindak Lanjut';
        } elseif ($totalScore >= 1) {
            $riskLevel = 'Risiko Sedang';
            $recommendation = 'Terdapat faktor risiko TB. Lakukan pemantauan mandiri dan konsultasikan ke fasilitas kesehatan jika gejala memberat.';
            $status = 'Dalam Pemantauan';
        } else {
            $riskLevel = 'Risiko Rendah';
            $recommendation = 'Kondisi kesehatan saat ini tidak menunjukkan gejala TB yang signifikan. Jaga pola hidup bersih dan sehat (PHBS).';
            $status = 'Selesai';
        }

        $tz = $this->evaluator->timezone();
        $nowWib = Carbon::now($tz);

        // Strictly read age from DB DOB or DB contact->age (never spoofed client input)
        if ($contact) {
            $dobStr = $contact->date_of_birth
                ? Carbon::parse($contact->date_of_birth)->format('Y-m-d')
                : null;
            $age = $dobStr
                ? $this->evaluator->calculateAgeFromDob($dobStr, $nowWib)
                : (int) ($contact->age ?? 0);
            $patientId = $contact->patient_id;
            $personName = $contact->name;
            $nik = $contact->nik;
            $phone = $contact->phone;
            $gender = $contact->gender ?? 'L';
            $puskesmasId = optional($contact->patient)->puskesmas_id ?? (Puskesmas::value('id') ?? 1);
            $address = $contact->address ?: optional($contact->patient)->address;
        } else {
            $age = (int) ($patient->age ?? 25);
            $patientId = $patient ? $patient->id : null;
            $personName = $user->name;
            $nik = $patient ? $patient->nik : null;
            $phone = $user->phone;
            $gender = $user->gender ?? 'L';
            $puskesmasId = $patient ? $patient->puskesmas_id : (Puskesmas::value('id') ?? 1);
            $address = $patient ? $patient->address : null;
        }

        $refPatient = $contact ? $contact->patient : $patient;
        $subdistrictId = optional($refPatient)->subdistrict_id;
        $villageId = optional($refPatient)->village_id;
        $districtId = optional(optional($refPatient)->subdistrict)->district_id;
        $provinceId = optional(optional(optional($refPatient)->subdistrict)->district)->province_id;

        $screening = DB::transaction(function () use (
            $user,
            $contact,
            $patientId,
            $personName,
            $nik,
            $phone,
            $gender,
            $age,
            $address,
            $puskesmasId,
            $provinceId,
            $districtId,
            $subdistrictId,
            $villageId,
            $request,
            $questions,
            $answers,
            $totalScore,
            $symptomsCount,
            $hasCritical,
            $riskLevel,
            $recommendation,
            $status,
            $nowWib
        ) {
            $code = $this->persistence->generateUniqueCodeLocked($nowWib);
            $categoryId = $request->input('category_id') ?? ($questions->first() ? $questions->first()->screening_category_id : null);

            $screening = Screening::create([
                'code'                  => $code,
                'user_id'               => $user->id,
                'patient_id'            => $patientId,
                'close_contact_id'      => $contact ? $contact->id : null,
                'tb_classification'     => $request->input('tb_classification') ?? 'TB Paru',
                'extrapulmonary_organ'  => $request->input('extrapulmonary_organ'),
                'screening_category_id' => $categoryId,
                'puskesmas_id'          => $puskesmasId,
                'province_id'           => $provinceId,
                'district_id'           => $districtId,
                'subdistrict_id'        => $subdistrictId,
                'village_id'            => $villageId,
                'person_name'           => $personName,
                'nik'                   => $nik,
                'phone'                 => $phone,
                'gender'                => in_array(strtoupper((string) $gender), ['L', 'P'], true) ? strtoupper((string) $gender) : 'L',
                'age'                   => $age,
                'address'               => $address,
                'total_score'           => $totalScore,
                'symptoms_count'        => $symptomsCount,
                'has_critical_symptom'  => $hasCritical,
                'risk_level'            => $riskLevel,
                'recommendation'        => $recommendation,
                'status'                => $status,
                'notes'                 => $request->input('notes') ?? ($contact ? "Skrining Anggota Serumah {$contact->name} ({$contact->relationship})" : 'Skrining Legacy API'),
                'screened_at'           => $nowWib,
            ]);

            foreach ($answers as $ans) {
                $q = $questions->get($ans['question_id']);
                if (!$q) {
                    continue;
                }
                $ansVal = (int) $ans['answer'];
                $groupName = $q->group ?: (optional($q->groupParent)->group ?: ($q->is_critical ? 'Skrining Gejala' : 'Faktor Risiko'));

                ScreeningAnswer::create([
                    'screening_id'          => $screening->id,
                    'screening_question_id' => $q->id,
                    'question_code'         => $q->question_code,
                    'question_text'         => $q->question ?? 'Pertanyaan Skrining',
                    'group_name'            => $groupName,
                    'answer'                => (string) $ansVal,
                    'is_critical'           => (bool) $q->is_critical,
                    'score'                 => $ansVal === 1 ? ($q->is_critical ? 2 : 1) : 0,
                    'duration_days'         => $ans['duration_days'] ?? null,
                    'notes'                 => $ansVal === 1 ? 'Menjawab Ya' : 'Menjawab Tidak',
                ]);
            }

            if ($contact) {
                $contact->screening_date = $nowWib->format('Y-m-d');
                $contact->screening_result = $riskLevel;
                $contact->tpt_status = ($riskLevel === 'Risiko Tinggi' || $riskLevel === 'Risiko Sedang') ? 'Perlu Evaluasi' : 'Tidak Perlu';
                $contact->save();
            }

            return $screening;
        });

        return response()->json([
            'success'        => true,
            'message'        => 'Skrining berhasil diproses dan tersimpan di database.',
            'result'         => $hasCritical ? 'Terduga TB' : 'Bukan Terduga TB',
            'risk_level'     => $riskLevel,
            'recommendation' => $recommendation,
            'data'           => [
                'id'                    => $screening->id,
                'code'                  => $screening->code,
                'person_name'           => $screening->person_name,
                'tb_classification'     => $screening->tb_classification ?? 'TB Paru',
                'extrapulmonary_organ'  => $screening->extrapulmonary_organ,
                'close_contact_id'      => $screening->close_contact_id,
                'risk_level'            => $screening->risk_level,
                'status'                => $screening->status,
                'total_score'           => $screening->total_score,
                'symptoms_count'        => $screening->symptoms_count,
                'recommendation'        => $screening->recommendation,
                'screened_at'           => $screening->screened_at ? $screening->screened_at->toIso8601String() : null,
                'screened_at_formatted' => $screening->screened_at ? $screening->screened_at->locale('id')->isoFormat('D MMMM Y') : null,
            ],
        ]);
    }
}
