<?php

namespace Database\Seeders;

use App\Models\ScreeningCategory;
use App\Models\ScreeningQuestion;
use Illuminate\Database\Seeder;

class ScreeningQuestionsSeeder extends Seeder
{
    /**
     * Seed canonical, idempotent, non-inverted questions mapped by stable question_code.
     * Legacy uncoded/inverted rows remain untouched (is_active = false) to protect historical answers.
     *
     * @return void
     */
    public function run()
    {
        if (!ScreeningCategory::where('code', 'AGE_15_PLUS')->exists()
            || !ScreeningCategory::where('code', 'AGE_UNDER_15')->exists()) {
            $this->call(ScreeningCategoriesSeeder::class);
        }

        $adultCategory = ScreeningCategory::where('code', 'AGE_15_PLUS')->firstOrFail();
        $childCategory = ScreeningCategory::where('code', 'AGE_UNDER_15')->firstOrFail();

        // Preserve historical rows while hiding legacy uncoded duplicates/inversions from active API queries
        ScreeningQuestion::whereNull('question_code')->update(['is_active' => false]);

        $this->seedCategoryTree($adultCategory, includeElderly: true);
        $this->seedCategoryTree($childCategory, includeElderly: false);

        // Ensure RF-05 (Lansia > 60 Tahun) never appears active inside child (<15) category
        ScreeningQuestion::where('screening_category_id', $childCategory->id)
            ->where('question_code', 'RF-05')
            ->update(['is_active' => false]);
    }

    protected function seedCategoryTree(ScreeningCategory $category, bool $includeElderly): void
    {
        $groups = [
            [
                'code'     => 'GRP-RF',
                'group'    => 'Faktor Risiko',
                'ordering' => 1,
                'items'    => array_values(array_filter([
                    [
                        'question_code' => 'RF-01',
                        'question'      => 'Riwayat kontak TBC (TB SO / TB RO / Tidak)',
                        'input_type'    => 'enum_tb_contact',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 1,
                    ],
                    [
                        'question_code' => 'RF-02',
                        'question'      => 'Riwayat TBC dan pernah berobat OAT (nama obat bila Ya)',
                        'input_type'    => 'boolean_with_text',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 2,
                    ],
                    [
                        'question_code' => 'RF-03',
                        'question'      => 'Merokok',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 3,
                    ],
                    [
                        'question_code' => 'RF-04',
                        'question'      => 'Riwayat DM / Kencing Manis',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 4,
                    ],
                    $includeElderly ? [
                        'question_code' => 'RF-05',
                        'question'      => 'Lansia > 60 Tahun (otomatis dari tanggal lahir)',
                        'input_type'    => 'derived_boolean',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 5,
                    ] : null,
                    [
                        'question_code' => 'RF-06',
                        'question'      => 'Ibu Hamil (khusus perempuan sesuai ketentuan formulir)',
                        'input_type'    => 'conditional_boolean_female',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => $includeElderly ? 6 : 5,
                    ],
                ])),
            ],
            [
                'code'     => 'GRP-MEAS',
                'group'    => 'Pengukuran Klinis',
                'ordering' => 2,
                'items'    => [
                    [
                        'question_code' => 'MEAS-01',
                        'question'      => 'Berat Badan (kg)',
                        'input_type'    => 'decimal',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 1,
                    ],
                    [
                        'question_code' => 'MEAS-02',
                        'question'      => 'Tinggi Badan (cm)',
                        'input_type'    => 'decimal',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 2,
                    ],
                    [
                        'question_code' => 'MEAS-03',
                        'question'      => 'Tekanan Darah Sistolik (mmHg)',
                        'input_type'    => 'integer',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 3,
                    ],
                    [
                        'question_code' => 'MEAS-04',
                        'question'      => 'Tekanan Darah Diastolik (mmHg)',
                        'input_type'    => 'integer',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 4,
                    ],
                    [
                        'question_code' => 'MEAS-05',
                        'question'      => 'GDS / Gula Darah Sewaktu (mg/dL)',
                        'input_type'    => 'decimal',
                        'is_critical'   => false,
                        'is_required'   => false,
                        'ordering'      => 5,
                    ],
                ],
            ],
            [
                'code'     => 'GRP-SYM-MAIN',
                'group'    => 'Gejala Utama',
                'ordering' => 3,
                'items'    => [
                    [
                        'question_code' => 'SYM-MAIN',
                        'question'      => 'Batuk terus menerus, berdahak atau tidak berdahak',
                        'input_type'    => 'boolean',
                        'is_critical'   => true,
                        'is_required'   => true,
                        'ordering'      => 1,
                    ],
                ],
            ],
            [
                'code'     => 'GRP-SYM-ADD',
                'group'    => 'Gejala Tambahan',
                'ordering' => 4,
                'items'    => [
                    [
                        'question_code' => 'SYM-01',
                        'question'      => 'BB turun tanpa penyebab jelas',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 1,
                    ],
                    [
                        'question_code' => 'SYM-02',
                        'question'      => 'BB tidak naik',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 2,
                    ],
                    [
                        'question_code' => 'SYM-03',
                        'question'      => 'Nafsu makan turun',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 3,
                    ],
                    [
                        'question_code' => 'SYM-04',
                        'question'      => 'Demam yang tidak diketahui penyebabnya ≥ 2 minggu',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 4,
                    ],
                    [
                        'question_code' => 'SYM-05',
                        'question'      => 'Badan lemas/lesu ≥ 2 minggu',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 5,
                    ],
                    [
                        'question_code' => 'SYM-06',
                        'question'      => 'Berkeringat di malam hari meskipun tanpa melakukan kegiatan',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 6,
                    ],
                    [
                        'question_code' => 'SYM-07',
                        'question'      => 'Sesak napas',
                        'input_type'    => 'boolean',
                        'is_critical'   => false,
                        'is_required'   => true,
                        'ordering'      => 7,
                    ],
                    [
                        'question_code' => 'SYM-08',
                        'question'      => 'Kadang dahak bercampur darah',
                        'input_type'    => 'boolean',
                        'is_critical'   => true,
                        'is_required'   => true,
                        'ordering'      => 8,
                    ],
                ],
            ],
        ];

        foreach ($groups as $groupDef) {
            $parent = ScreeningQuestion::updateOrCreate(
                [
                    'screening_category_id' => $category->id,
                    'question_code'         => $groupDef['code'],
                ],
                [
                    'group'       => $groupDef['group'],
                    'group_id'    => null,
                    'question'    => null,
                    'input_type'  => 'group',
                    'is_critical' => false,
                    'is_required' => false,
                    'is_active'   => true,
                    'ordering'    => $groupDef['ordering'],
                ]
            );

            foreach ($groupDef['items'] as $item) {
                ScreeningQuestion::updateOrCreate(
                    [
                        'screening_category_id' => $category->id,
                        'question_code'         => $item['question_code'],
                    ],
                    [
                        'group'       => $groupDef['group'],
                        'group_id'    => $parent->id,
                        'question'    => $item['question'],
                        'input_type'  => $item['input_type'],
                        'is_critical' => $item['is_critical'],
                        'is_required' => $item['is_required'],
                        'is_active'   => true,
                        'ordering'    => $item['ordering'],
                    ]
                );
            }
        }
    }
}
