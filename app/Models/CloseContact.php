<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasEncryptedId;

class CloseContact extends Model
{
    use HasFactory, HasEncryptedId;

    protected $table = 'close_contacts';
    protected $guarded = [];

    protected $casts = [
        'screening_date' => 'date',
        'date_of_birth'  => 'date',
    ];

    protected $appends = [
        'gender_label',
    ];

    public function getGenderLabelAttribute()
    {
        return $this->gender === 'P' ? 'Perempuan' : 'Laki-laki';
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function screenings()
    {
        return $this->hasMany(Screening::class, 'close_contact_id')->orderByDesc('id');
    }

    public function latestScreening()
    {
        return $this->hasOne(Screening::class, 'close_contact_id')->latestOfMany();
    }

    /**
     * Exact comparison helpers so "Bukan Terduga TB" never matches "Terduga TB".
     */
    public function isTerdugaResult(): bool
    {
        $raw = trim((string) $this->screening_result);
        if (strcasecmp($raw, 'Bukan Terduga TB') === 0) {
            return false;
        }
        if (strcasecmp($raw, 'Terduga TB') === 0) {
            return true;
        }

        return stripos($raw, 'Gejala') !== false || stripos($raw, 'Positif') !== false;
    }

    public function isBukanTerdugaResult(): bool
    {
        $raw = trim((string) $this->screening_result);

        return strcasecmp($raw, 'Bukan Terduga TB') === 0
            || stripos($raw, 'Sehat') !== false;
    }

    public function scopeAccessibleBy($query, User $user)
    {
        if ($user->user_type_id == 1) {
            return $query;
        }

        return $query->whereHas('patient', function ($q) use ($user) {
            $q->accessibleBy($user);
        });
    }

    public function isAccessibleBy(User $user): bool
    {
        if ($user->user_type_id == 1) {
            return true;
        }

        return optional($this->patient)->isAccessibleBy($user) ?? false;
    }

    /**
     * Standardize close contact name to Title Case upon setting.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = \App\Helpers\NameFormatter::format($value);
    }

    /**
     * Standardize close contact name to Title Case upon retrieval.
     */
    public function getNameAttribute($value)
    {
        return \App\Helpers\NameFormatter::format($value ?? ($this->attributes['name'] ?? null));
    }
}
