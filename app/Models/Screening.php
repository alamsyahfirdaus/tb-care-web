<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasEncryptedId;

class Screening extends Model
{
    use HasFactory, HasEncryptedId;

    protected $table = 'screenings';
    protected $guarded = [];

    protected $casts = [
        'date_of_birth'             => 'date',
        'screened_at'               => 'datetime',
        'reviewed_at'               => 'datetime',
        'has_critical_symptom'      => 'boolean',
        'has_tb_treatment_history'  => 'boolean',
        'is_smoker'                 => 'boolean',
        'has_diabetes'              => 'boolean',
        'is_elderly'                => 'boolean',
        'is_pregnant'               => 'boolean',
        'has_main_symptom'          => 'boolean',
        'weight_kg'                 => 'float',
        'height_cm'                 => 'float',
        'gds_mg_dl'                 => 'float',
        'bmi_value'                 => 'float',
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isLegacyRecord(): bool
    {
        return is_null($this->screening_result);
    }

    /**
     * Exact comparison helpers so "Bukan Terduga TB" never matches "Terduga TB".
     */
    public function isTerdugaTb(): bool
    {
        return trim((string) $this->screening_result) === 'Terduga TB';
    }

    public function isBukanTerdugaTb(): bool
    {
        return trim((string) $this->screening_result) === 'Bukan Terduga TB';
    }

    public function effectiveResultLabel(): ?string
    {
        if ($this->isLegacyRecord()) {
            return null;
        }

        return trim((string) $this->screening_result);
    }

    public function isCloseContactScreening(): bool
    {
        return !is_null($this->close_contact_id);
    }

    public function displaySubjectAge(): ?int
    {
        if (!is_null($this->age_at_screening)) {
            return (int) $this->age_at_screening;
        }

        return is_null($this->age) ? null : (int) $this->age;
    }

    public function displayAgeCategory(): string
    {
        $raw = trim((string) $this->age_category);
        if ($raw === '<15' || $raw === 'AGE_UNDER_15' || $raw === 'UNDER_15') {
            return '< 15 Tahun';
        }
        if ($raw === '>=15' || $raw === 'AGE_15_PLUS' || $raw === '15_PLUS') {
            return '>= 15 Tahun';
        }

        $age = $this->displaySubjectAge();
        if (!is_null($age)) {
            return $age < 15 ? '< 15 Tahun' : '>= 15 Tahun';
        }

        return '-';
    }

    public function tbContactHistoryLabel(): string
    {
        $val = strtolower(trim((string) $this->tb_contact_history));
        if ($val === 'tb_so') {
            return 'Ya — Kontak TB SO (Sensitif Obat)';
        }
        if ($val === 'tb_ro') {
            return 'Ya — Kontak TB RO (Resistan Obat)';
        }
        if ($val === 'tidak') {
            return 'Tidak Ada Riwayat Kontak TB';
        }

        return '-';
    }

    /**
     * Deterministic explanation strictly from stored matched_rule (no clinical recalculation).
     */
    public function deterministicRuleExplanation(): ?string
    {
        if ($this->isLegacyRecord() || empty($this->matched_rule)) {
            return null;
        }

        switch ($this->matched_rule) {
            case 'RULE_A':
                return 'Aturan A (Usia < 15 tahun dengan minimal 1 gejala TB) -> Hasil skrining: Terduga TB.';
            case 'RULE_B':
                return 'Aturan B (Usia >= 15 tahun dengan gejala utama disertai >= 1 gejala tambahan) -> Hasil skrining: Terduga TB.';
            case 'RULE_C':
                return 'Aturan C (Tanpa gejala dengan >= 2 faktor risiko) -> Hasil skrining: Terduga TB.';
            case 'RULE_D':
                return 'Aturan D (Tidak memenuhi kriteria Aturan A, B, maupun C) -> Hasil skrining: Bukan Terduga TB.';
            default:
                return null;
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function closeContact()
    {
        return $this->belongsTo(CloseContact::class, 'close_contact_id');
    }

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class, 'puskesmas_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class, 'subdistrict_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function category()
    {
        return $this->belongsTo(ScreeningCategory::class, 'screening_category_id');
    }

    public function answers()
    {
        return $this->hasMany(ScreeningAnswer::class, 'screening_id');
    }

    public function getNameAttribute()
    {
        return $this->person_name ?? (optional($this->user)->name ?? 'Peserta Skrining');
    }

    public function getScreeningDateAttribute()
    {
        return $this->screened_at ?? $this->created_at;
    }

    public function scopeAccessibleBy($query, User $user)
    {
        // 1. Admin: full access
        if ($user->user_type_id == 1) {
            return $query;
        }

        // 2. Pasien: only self or linked patient
        if ($user->user_type_id == 2) {
            $patientId = optional($user->patient)->id;
            return $query->where(function ($q) use ($user, $patientId) {
                $q->where('user_id', $user->id);
                if ($patientId) {
                    $q->orWhere('patient_id', $patientId);
                }
            });
        }

        // 3. Petugas
        if ($user->user_type_id == 3) {
            $officer = $user->officer;
            if (!$officer) {
                return $query->whereRaw('1 = 0');
            }

            // Dinkes Provinsi
            if ($officer->officer_type_id == 1) {
                $dist = District::find($officer->district_id);
                $provId = $dist ? $dist->province_id : null;
                if (!$provId) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where(function ($q) use ($provId, $user) {
                    $q->whereHas('puskesmas.subdistrict.district', fn($pq) => $pq->where('province_id', $provId))
                      ->orWhereHas('subdistrict.district', fn($sq) => $sq->where('province_id', $provId))
                      ->orWhereHas('village.subdistrict.district', fn($vq) => $vq->where('province_id', $provId))
                      ->orWhereHas('patient', fn($pq) => $pq->accessibleBy($user));
                });
            }

            // Dinkes Kab/Kota
            if ($officer->officer_type_id == 2) {
                $districtId = $officer->district_id;
                if (!$districtId) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where(function ($q) use ($districtId, $user) {
                    $q->whereHas('puskesmas.subdistrict', fn($pq) => $pq->where('district_id', $districtId))
                      ->orWhereHas('subdistrict', fn($sq) => $sq->where('district_id', $districtId))
                      ->orWhereHas('village.subdistrict', fn($vq) => $vq->where('district_id', $districtId))
                      ->orWhereHas('patient', fn($pq) => $pq->accessibleBy($user));
                });
            }

            // PJTB Puskesmas
            if ($officer->officer_type_id == 3) {
                if (!$officer->puskesmas_id) {
                    return $query->whereRaw('1 = 0');
                }
                return $query->where(function ($q) use ($officer, $user) {
                    $q->where('puskesmas_id', $officer->puskesmas_id)
                      ->orWhereHas('patient', fn($pq) => $pq->where('puskesmas_id', $officer->puskesmas_id));
                });
            }

            // Kader Puskesmas
            if ($officer->officer_type_id == 4) {
                return $query->where(function ($q) use ($user) {
                    $q->whereHas('patient', fn($pq) => $pq->accessibleBy($user));
                });
            }
        }

        return $query->whereRaw('1 = 0');
    }

    public function isAccessibleBy(User $user): bool
    {
        return self::where('id', $this->id)->accessibleBy($user)->exists();
    }
}
