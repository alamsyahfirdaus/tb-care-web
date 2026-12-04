<?php

namespace App\Http\Requests;

use App\Services\Screening\ScreeningEvaluationService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SubmitScreeningRequest extends FormRequest
{
    public function authorize()
    {
        $user = $this->user();
        if (!$user || (method_exists($user, 'isKader') && $user->isKader())) {
            return false;
        }

        return true; // Ownership & Anti-IDOR rules enforced in controller
    }

    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Kader tidak memiliki wewenang mengirim skrining mandiri pasien.',
        ], 403));
    }

    public function isV2Payload(): bool
    {
        if ($this->hasAny(['risk_factors', 'main_symptom', 'additional_symptoms', 'measurements'])) {
            return true;
        }

        if ($this->input('version') === 'v2') {
            return true;
        }

        return !$this->has('answers');
    }

    protected function prepareForValidation()
    {
        if (!$this->isV2Payload()) {
            return;
        }

        $rf = $this->input('risk_factors');
        if (is_array($rf)) {
            if (array_key_exists('tb_oat_medication_name', $rf) && trim((string) $rf['tb_oat_medication_name']) === '') {
                $rf['tb_oat_medication_name'] = null;
            }
            $this->merge(['risk_factors' => $rf]);
        }

        $meas = $this->input('measurements');
        if (is_array($meas)) {
            foreach (['weight_kg', 'height_cm', 'blood_pressure_systolic', 'blood_pressure_diastolic', 'gds_mg_dl'] as $key) {
                if (array_key_exists($key, $meas) && trim((string) $meas[$key]) === '') {
                    $meas[$key] = null;
                }
            }
            $this->merge(['measurements' => $meas]);
        }

        if ($this->has('idempotency_key') && trim((string) $this->input('idempotency_key')) === '') {
            $this->merge(['idempotency_key' => null]);
        }
    }

    public function rules()
    {
        if (!$this->isV2Payload()) {
            return [
                'answers'               => 'required|array|min:1',
                'answers.*.question_id' => 'required|exists:screening_questions,id',
                'answers.*.answer'      => 'required|in:0,1',
                'close_contact_id'      => 'nullable|integer|exists:close_contacts,id',
                'category_id'           => 'nullable|integer|exists:screening_categories,id',
                'tb_classification'     => 'nullable|string|in:TB Paru,TB Ekstraparu,Keduanya',
                'extrapulmonary_organ'  => 'nullable|string|max:255',
                'notes'                 => 'nullable|string|max:1000',
            ];
        }

        $rules = [
            'close_contact_id'                       => 'required|integer|exists:close_contacts,id',
            'idempotency_key'                        => 'nullable|string|min:8|max:64',
            'risk_factors'                           => 'required|array',
            'risk_factors.tb_contact_history'        => 'required|string',
            'risk_factors.has_tb_treatment_history'  => 'required|boolean',
            'risk_factors.tb_oat_medication_name'    => 'nullable|string|max:255',
            'risk_factors.is_smoker'                 => 'required|boolean',
            'risk_factors.has_diabetes'              => 'required|boolean',
            'risk_factors.is_pregnant'               => 'nullable|boolean',
            'measurements'                           => 'nullable|array',
            'measurements.weight_kg'                 => 'nullable|numeric|min:1|max:300',
            'measurements.height_cm'                 => 'nullable|numeric|min:30|max:250',
            'measurements.blood_pressure_systolic'   => 'nullable|integer|min:40|max:260|required_with:measurements.blood_pressure_diastolic',
            'measurements.blood_pressure_diastolic'  => 'nullable|integer|min:20|max:180|required_with:measurements.blood_pressure_systolic',
            'measurements.gds_mg_dl'                 => 'nullable|numeric|min:20|max:1200',
            'main_symptom'                           => 'required|boolean',
            'additional_symptoms'                    => 'required|array',
            'notes'                                  => 'nullable|string|max:1000',
        ];

        foreach (ScreeningEvaluationService::ADDITIONAL_SYMPTOM_KEYS as $symptomKey) {
            $rules["additional_symptoms.{$symptomKey}"] = 'required|boolean';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'close_contact_id.required'                      => 'Anggota serumah wajib dipilih.',
            'close_contact_id.exists'                        => 'Data anggota serumah tidak ditemukan.',
            'risk_factors.required'                          => 'Data faktor risiko wajib diisi.',
            'risk_factors.tb_contact_history.required'       => 'Riwayat kontak TB wajib dipilih.',
            'risk_factors.has_tb_treatment_history.required' => 'Riwayat pengobatan OAT wajib dipilih.',
            'risk_factors.is_smoker.required'                => 'Status merokok wajib dipilih.',
            'risk_factors.has_diabetes.required'             => 'Riwayat Diabetes Melitus wajib dipilih.',
            'measurements.weight_kg.min'                     => 'Berat badan minimal 1 kg.',
            'measurements.weight_kg.max'                     => 'Berat badan maksimal 300 kg.',
            'measurements.height_cm.min'                     => 'Tinggi badan minimal 30 cm.',
            'measurements.height_cm.max'                     => 'Tinggi badan maksimal 250 cm.',
            'measurements.blood_pressure_systolic.required_with'  => 'Tekanan darah sistolik dan diastolik harus diisi berpasangan.',
            'measurements.blood_pressure_diastolic.required_with' => 'Tekanan darah sistolik dan diastolik harus diisi berpasangan.',
            'measurements.gds_mg_dl.min'                     => 'GDS minimal 20 mg/dL.',
            'measurements.gds_mg_dl.max'                     => 'GDS maksimal 1200 mg/dL.',
            'main_symptom.required'                          => 'Pertanyaan gejala utama batuk terus-menerus wajib dijawab.',
            'additional_symptoms.required'                   => 'Pertanyaan gejala tambahan wajib diisi lengkap.',
        ];
    }

    public function withValidator(Validator $validator)
    {
        if (!$this->isV2Payload()) {
            return;
        }

        $validator->after(function (Validator $validator) {
            $rf = $this->input('risk_factors', []);
            if (is_array($rf)) {
                $tbContact = $rf['tb_contact_history'] ?? null;
                if ($tbContact !== null && $tbContact !== '') {
                    $normalized = preg_replace('/\s+/', '_', strtolower(trim((string) $tbContact)));
                    if (!in_array($normalized, ['tb_so', 'tbso', 'tb_ro', 'tbro', 'tidak', 'no', 'none'], true)) {
                        $validator->errors()->add(
                            'risk_factors.tb_contact_history',
                            'Pilihan riwayat kontak TB harus TB SO, TB RO, atau Tidak.'
                        );
                    }
                }

                $hasOat = filter_var($rf['has_tb_treatment_history'] ?? false, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                $oatName = trim((string) ($rf['tb_oat_medication_name'] ?? ''));
                if ($hasOat === true && mb_strlen($oatName) < 2) {
                    $validator->errors()->add(
                        'risk_factors.tb_oat_medication_name',
                        'Nama obat TB/OAT wajib diisi minimal 2 karakter jika pernah berobat OAT.'
                    );
                }
            }

            $meas = $this->input('measurements', []);
            if (is_array($meas)) {
                $sys = $meas['blood_pressure_systolic'] ?? null;
                $dia = $meas['blood_pressure_diastolic'] ?? null;
                if ($sys !== null && $dia !== null && is_numeric($sys) && is_numeric($dia)) {
                    if ((int) $dia >= (int) $sys) {
                        $validator->errors()->add(
                            'measurements.blood_pressure_diastolic',
                            'Tekanan sistolik harus lebih besar dari diastolik.'
                        );
                    }
                }
            }
        });
    }

    /**
     * Extract strictly whitelisted input only; never trust spoofed derived/ownership keys.
     */
    public function safeV2Payload(): array
    {
        $validated = $this->validated();

        return [
            'close_contact_id'    => (int) $validated['close_contact_id'],
            'idempotency_key'     => $validated['idempotency_key'] ?? null,
            'risk_factors'        => $validated['risk_factors'],
            'measurements'        => $validated['measurements'] ?? [],
            'main_symptom'        => (bool) $validated['main_symptom'],
            'additional_symptoms' => $validated['additional_symptoms'],
            'notes'               => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
