<?php

namespace Database\Seeders;

use App\Models\ScreeningCategory;
use Illuminate\Database\Seeder;

class ScreeningCategoriesSeeder extends Seeder
{
    /**
     * Run idempotent, non-destructive canonical age category seeding.
     * Preserves legacy category IDs referenced by historical screenings.
     *
     * @return void
     */
    public function run()
    {
        $definitions = [
            [
                'code'        => 'AGE_15_PLUS',
                'name'        => 'Usia ≥ 15 Tahun',
                'min_age'     => 15,
                'max_age'     => null,
                'description' => 'Formulir Skrining Tuberkulosis untuk usia 15 tahun ke atas (remaja, dewasa, & lansia).',
            ],
            [
                'code'        => 'AGE_UNDER_15',
                'name'        => 'Usia < 15 Tahun',
                'min_age'     => 0,
                'max_age'     => 14,
                'description' => 'Formulir Skrining Tuberkulosis untuk anak usia di bawah 15 tahun.',
            ],
        ];

        $activeIds = [];

        foreach ($definitions as $def) {
            $category = ScreeningCategory::where('code', $def['code'])->first();

            if (!$category) {
                $query = ScreeningCategory::query()->whereNull('code');
                if ($def['code'] === 'AGE_15_PLUS') {
                    $query->where('min_age', 15);
                } else {
                    $query->where('min_age', 0)->where('max_age', 14);
                }
                $category = $query->orderBy('id')->first();
            }

            if ($category) {
                $category->update([
                    'code'        => $def['code'],
                    'name'        => $def['name'],
                    'min_age'     => $def['min_age'],
                    'max_age'     => $def['max_age'],
                    'description' => $def['description'],
                    'is_active'   => true,
                ]);
            } else {
                $category = ScreeningCategory::create([
                    'code'        => $def['code'],
                    'name'        => $def['name'],
                    'min_age'     => $def['min_age'],
                    'max_age'     => $def['max_age'],
                    'description' => $def['description'],
                    'is_active'   => true,
                ]);
            }

            $activeIds[] = $category->id;
        }

        // Deactivate any duplicate legacy rows non-destructively without breaking historical FK rows
        ScreeningCategory::whereNotIn('id', $activeIds)->update(['is_active' => false]);
    }
}
