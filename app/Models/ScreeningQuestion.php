<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasEncryptedId;

class ScreeningQuestion extends Model
{
    use HasFactory, HasEncryptedId;

    protected $table = 'screening_questions';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = [
        'is_critical' => 'boolean',
        'is_required' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function category()
    {
        return $this->belongsTo(ScreeningCategory::class, 'screening_category_id');
    }

    public function groupParent()
    {
        return $this->belongsTo(ScreeningQuestion::class, 'group_id');
    }

    public function subQuestions()
    {
        return $this->hasMany(ScreeningQuestion::class, 'group_id');
    }

    public function getQuestionTextAttribute()
    {
        return $this->attributes['question'] ?? null;
    }

    public function setQuestionTextAttribute($value)
    {
        $this->attributes['question'] = $value;
    }
}
