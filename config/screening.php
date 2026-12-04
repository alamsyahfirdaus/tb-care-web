<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authoritative Screening Timezone
    |--------------------------------------------------------------------------
    | Seluruh kalkulasi tanggal lahir -> usia dan timestamp skrining memakai
    | kalender Asia/Jakarta (WIB).
    */
    'timezone' => 'Asia/Jakarta',

    /*
    |--------------------------------------------------------------------------
    | Age Boundaries (Phase 3 Confirmed Baseline)
    |--------------------------------------------------------------------------
    | - child_max_age_exclusive: < 15 menggunakan Rule A; >= 15 menggunakan Rule B
    | - elderly_min_age_exclusive: > 60 (DECISION 4: usia 60 = bukan lansia,
    |   usia 61+ = lansia -> RF-05 = 1)
    */
    'child_max_age_exclusive'   => 15,
    'elderly_min_age_exclusive' => 60,

    /*
    |--------------------------------------------------------------------------
    | Pregnancy Applicability (RF-06 — CV-03 / DEC-P3-02)
    |--------------------------------------------------------------------------
    | Mengikuti baseline Phase 3: tidak mengarang batas usia anak tanpa
    | validasi klinis. pregnancy_min_age = null berarti berlaku untuk gender 'P'.
    | Nilai ini disiapkan agar mudah dikonfigurasi bila program TB menetapkan batas.
    */
    'pregnancy_applicable_gender' => 'P',
    'pregnancy_min_age'           => null,

    /*
    |--------------------------------------------------------------------------
    | Clinical Validation Toggle for Case 9 & Case 10 (CV-01 / DEC-P3-01)
    |--------------------------------------------------------------------------
    | Baseline literal DECISION 2: Kasus usia >= 15 dengan hanya 1 gejala
    | (hanya gejala utama ATAU >=1 gejala tambahan tanpa batuk utama) + >= 2
    | faktor risiko tetap bernilai 'Bukan Terduga TB' (Rule D) dengan status
    | workflow 'Dalam Pemantauan'. Jangan diubah tanpa persetujuan klinis.
    */
    'escalate_adult_single_symptom_with_high_risk' => false,
];
