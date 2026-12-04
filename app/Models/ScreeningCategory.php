<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningCategory extends Model
{
    use HasFactory;

    protected $table = 'screening_categories';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = [
        'min_age'   => 'integer',
        'max_age'   => 'integer',
        'is_active' => 'boolean',
    ];

    public function questions()
    {
        return $this->hasMany(ScreeningQuestion::class, 'screening_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
