<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CloseContact;
use App\Models\Patient;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CloseContactController extends Controller
{
    public function index(Request $request)
    {
        $filterType = $request->query('filter'); // 'keluarga', 'screening'
        $relationshipFilter = $request->query('relationship');
        $resultFilter = $request->query('result');
        $keyword = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $query = CloseContact::accessibleBy(auth()->user())->with(['patient.user', 'patient.puskesmas', 'latestScreening']);

        if ($filterType == 'keluarga') {
            $query->where('relationship', 'Keluarga Serumah');
        }

        if ($filterType == 'screening') {
            $query->whereNotNull('screening_result');
        }

        if ($relationshipFilter) {
            $query->where('relationship', $relationshipFilter);
        }

        if ($resultFilter) {
            $query->where('screening_result', $resultFilter);
        }

        if ($keyword !== '') {
            $escapedKeyword = addcslashes($keyword, '\\%_');
            $query->where(function ($q) use ($escapedKeyword) {
                $q->where('contact_code', 'like', "%{$escapedKeyword}%")
                  ->orWhere('name', 'like', "%{$escapedKeyword}%")
                  ->orWhere('nik', 'like', "%{$escapedKeyword}%")
                  ->orWhere('phone', 'like', "%{$escapedKeyword}%")
                  ->orWhereHas('patient.user', function ($sub) use ($escapedKeyword) {
                      $sub->where('name', 'like', "%{$escapedKeyword}%");
                  });
            });
        }

        $contacts = $query->orderByDesc('id')->get();

        $pageTitle = 'Semua Kontak Erat Pasien TB';
        if ($filterType == 'keluarga') $pageTitle = 'Kontak Erat Keluarga Serumah';
        if ($filterType == 'screening') $pageTitle = 'Hasil Skrining & Investigasi Kontak';

        return view('admin.contacts.index', compact('contacts', 'filterType', 'relationshipFilter', 'resultFilter', 'keyword', 'pageTitle'))
            ->with([
                'title'        => $pageTitle,
                'pageSubtitle' => 'Investigasi kontak serumah dan lingkungan sekitar pasien TB untuk penemuan kasus dini dan pemberian TPT.'
            ]);
    }

    public function form(?string $encryptedId = null)
    {
        $isEdit = false;
        $contact = new CloseContact();

        if ($encryptedId) {
            $id = decrypt_id($encryptedId);
            $contact = CloseContact::with('patient.user')->findOrFail($id);
            if (!$contact->isAccessibleBy(auth()->user())) {
                abort(403, 'Anda tidak memiliki hak akses ke data kontak erat ini.');
            }
            $isEdit = true;
        }

        $patients = Patient::accessibleBy(auth()->user())->with('user')->get();

        return view('admin.contacts.form', compact('contact', 'patients', 'isEdit'))->with([
            'title'        => $isEdit ? ('Edit Kontak Erat: ' . $contact->name) : 'Tambah Kontak Erat',
            'pageTitle'    => $isEdit ? 'Edit Data Kontak Erat' : 'Pencatatan Kontak Erat Baru',
            'pageSubtitle' => $isEdit ? 'Perbarui hasil investigasi dan status terapi pencegahan (TPT).' : 'Registrasi data keluarga atau kontak erat pasien TB untuk dilakukan skrining.',
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function edit($id)
    {
        return $this->form($id);
    }

    public function save(Request $request, ?string $encryptedId = null)
    {
        $resolvedEncryptedId = $request->input('encrypted_id') ?? $encryptedId;
        $isEdit = !empty($resolvedEncryptedId);
        $contact = $isEdit ? CloseContact::findOrFail(decrypt_id($resolvedEncryptedId)) : new CloseContact();

        if ($isEdit && !$contact->isAccessibleBy(auth()->user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data kontak erat ini.');
        }

        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'name'             => 'required|string|max:255',
            'nik'              => 'nullable|string|max:20',
            'relationship'     => 'required|string',
            'gender'           => 'required|in:L,P',
            'age'              => 'required|integer|min:0|max:120',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'screening_date'   => 'nullable|date',
            'screening_result' => 'required|string',
            'tpt_status'       => 'required|string',
            'notes'            => 'nullable|string',
        ], [
            'patient_id.required'   => 'Pasien sumber penularan wajib dipilih.',
            'name.required'         => 'Nama kontak wajib diisi.',
            'relationship.required' => 'Hubungan kontak wajib dipilih.',
            'age.required'          => 'Umur kontak wajib diisi.',
        ]);

        $targetPatient = Patient::findOrFail($request->patient_id);
        if (!$targetPatient->isAccessibleBy(auth()->user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk pasien yang dipilih.');
        }

        return DB::transaction(function () use ($request, $contact, $isEdit) {
            $data = [
                'patient_id'       => $request->patient_id,
                'name'             => $request->name,
                'nik'              => $request->nik,
                'relationship'     => $request->relationship,
                'gender'           => $request->gender,
                'age'              => $request->age,
                'phone'            => $request->phone,
                'address'          => $request->address,
                'screening_date'   => $request->screening_date,
                'screening_result' => $request->screening_result,
                'tpt_status'       => $request->tpt_status,
                'notes'            => $request->notes,
            ];

            if (!$isEdit) {
                $prefix = 'KONT-' . Carbon::now()->format('Ym') . '-';
                $maxAttempts = 5;
                $attempt = 0;

                while ($attempt < $maxAttempts) {
                    $attempt++;
                    $lastContact = CloseContact::where('contact_code', 'like', $prefix . '%')->orderByDesc('id')->first();
                    $nextSeq = 1;
                    if ($lastContact && preg_match('/KONT-\d+-(\d+)/', $lastContact->contact_code, $matches)) {
                        $nextSeq = intval($matches[1]) + $attempt;
                    } else {
                        $nextSeq = $attempt;
                    }
                    $code = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                    $data['contact_code'] = $code;

                    try {
                        $contact->fill($data)->save();
                        break;
                    } catch (\Illuminate\Database\QueryException $e) {
                        if ($e->getCode() == 23000 && $attempt < $maxAttempts) {
                            continue;
                        }
                        throw $e;
                    }
                }

                ActivityLog::log('Tambah Kontak Erat', 'Kontak Erat', "Mencatat kontak erat {$contact->name} untuk Pasien ID {$contact->patient_id}.");
                $message = 'Data kontak erat berhasil dicatat.';
            } else {
                $contact->update($data);

                ActivityLog::log('Perbarui Kontak Erat', 'Kontak Erat', "Memperbarui kontak {$contact->name} (Kode {$contact->contact_code}).");
                $message = 'Data kontak erat berhasil diperbarui.';
            }

            return redirect()->route('contacts.index')->with('success', $message);
        });
    }

    public function store(Request $request)
    {
        return $this->save($request);
    }

    public function update(Request $request, $id)
    {
        return $this->save($request, $id);
    }

    public function show($id)
    {
        $id = decrypt_id($id);
        $contact = CloseContact::with('patient.user')->findOrFail($id);
        if (!$contact->isAccessibleBy(auth()->user())) {
            abort(403, 'Anda tidak memiliki hak akses ke data kontak erat ini.');
        }
        return redirect()->route('contacts.edit', $contact);
    }

    public function destroy($id)
    {
        $id = decrypt_id($id);
        $contact = CloseContact::findOrFail($id);

        if (!$contact->isAccessibleBy(auth()->user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data kontak erat ini.');
        }

        $name = $contact->name;

        DB::transaction(function () use ($contact) {
            $contact->delete();
        });

        ActivityLog::log('Hapus Kontak Erat', 'Kontak Erat', "Menghapus data kontak erat {$name}.");

        return redirect()->route('contacts.index')->with('success', "Kontak erat {$name} berhasil dihapus.");
    }
}
