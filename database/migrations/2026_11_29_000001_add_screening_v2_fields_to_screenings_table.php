<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScreeningV2FieldsToScreeningsTable extends Migration
{
    /**
     * Run additive backward-compatible screening schema additions.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('screenings')) {
            return;
        }

        Schema::table('screenings', function (Blueprint $table) {
            if (!Schema::hasColumn('screenings', 'idempotency_key')) {
                $table->string('idempotency_key', 64)->nullable()->unique('screenings_idempotency_key_unique')->after('code');
            }
            if (!Schema::hasColumn('screenings', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('screenings', 'age_at_screening')) {
                $table->unsignedTinyInteger('age_at_screening')->nullable()->after('age');
            }
            if (!Schema::hasColumn('screenings', 'age_category')) {
                $table->string('age_category', 20)->nullable()->after('age_at_screening');
            }
            if (!Schema::hasColumn('screenings', 'tb_contact_history')) {
                $table->string('tb_contact_history', 20)->nullable()->after('extrapulmonary_organ');
            }
            if (!Schema::hasColumn('screenings', 'has_tb_treatment_history')) {
                $table->boolean('has_tb_treatment_history')->nullable()->after('tb_contact_history');
            }
            if (!Schema::hasColumn('screenings', 'tb_oat_medication_name')) {
                $table->string('tb_oat_medication_name', 255)->nullable()->after('has_tb_treatment_history');
            }
            if (!Schema::hasColumn('screenings', 'is_smoker')) {
                $table->boolean('is_smoker')->nullable()->after('tb_oat_medication_name');
            }
            if (!Schema::hasColumn('screenings', 'has_diabetes')) {
                $table->boolean('has_diabetes')->nullable()->after('is_smoker');
            }
            if (!Schema::hasColumn('screenings', 'is_elderly')) {
                $table->boolean('is_elderly')->nullable()->after('has_diabetes');
            }
            if (!Schema::hasColumn('screenings', 'is_pregnant')) {
                $table->boolean('is_pregnant')->nullable()->after('is_elderly');
            }
            if (!Schema::hasColumn('screenings', 'weight_kg')) {
                $table->decimal('weight_kg', 5, 2)->nullable()->after('is_pregnant');
            }
            if (!Schema::hasColumn('screenings', 'height_cm')) {
                $table->decimal('height_cm', 5, 2)->nullable()->after('weight_kg');
            }
            if (!Schema::hasColumn('screenings', 'blood_pressure_systolic')) {
                $table->unsignedSmallInteger('blood_pressure_systolic')->nullable()->after('height_cm');
            }
            if (!Schema::hasColumn('screenings', 'blood_pressure_diastolic')) {
                $table->unsignedSmallInteger('blood_pressure_diastolic')->nullable()->after('blood_pressure_systolic');
            }
            if (!Schema::hasColumn('screenings', 'gds_mg_dl')) {
                $table->decimal('gds_mg_dl', 6, 2)->nullable()->after('blood_pressure_diastolic');
            }
            if (!Schema::hasColumn('screenings', 'bmi_value')) {
                $table->decimal('bmi_value', 5, 1)->nullable()->after('gds_mg_dl');
            }
            if (!Schema::hasColumn('screenings', 'has_main_symptom')) {
                $table->boolean('has_main_symptom')->nullable()->after('bmi_value');
            }
            if (!Schema::hasColumn('screenings', 'additional_symptoms_count')) {
                $table->unsignedTinyInteger('additional_symptoms_count')->nullable()->after('has_main_symptom');
            }
            if (!Schema::hasColumn('screenings', 'risk_factors_count')) {
                $table->unsignedTinyInteger('risk_factors_count')->nullable()->after('additional_symptoms_count');
            }
            if (!Schema::hasColumn('screenings', 'screening_result')) {
                $table->string('screening_result', 50)->nullable()->index('screenings_screening_result_idx')->after('risk_factors_count');
            }
            if (!Schema::hasColumn('screenings', 'matched_rule')) {
                $table->string('matched_rule', 20)->nullable()->after('screening_result');
            }
            if (!Schema::hasColumn('screenings', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('notes')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('screenings', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });
    }

    /**
     * Safely roll back added columns and indexes.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('screenings')) {
            return;
        }

        Schema::table('screenings', function (Blueprint $table) {
            if (Schema::hasColumn('screenings', 'reviewed_by')) {
                $table->dropForeign(['reviewed_by']);
            }
            if (Schema::hasColumn('screenings', 'screening_result')) {
                $table->dropIndex('screenings_screening_result_idx');
            }
            if (Schema::hasColumn('screenings', 'idempotency_key')) {
                $table->dropUnique('screenings_idempotency_key_unique');
            }

            $columns = [
                'reviewed_at',
                'reviewed_by',
                'matched_rule',
                'screening_result',
                'risk_factors_count',
                'additional_symptoms_count',
                'has_main_symptom',
                'bmi_value',
                'gds_mg_dl',
                'blood_pressure_diastolic',
                'blood_pressure_systolic',
                'height_cm',
                'weight_kg',
                'is_pregnant',
                'is_elderly',
                'has_diabetes',
                'is_smoker',
                'tb_oat_medication_name',
                'has_tb_treatment_history',
                'tb_contact_history',
                'age_category',
                'age_at_screening',
                'date_of_birth',
                'idempotency_key',
            ];

            $existing = array_values(array_filter($columns, function ($col) {
                return Schema::hasColumn('screenings', $col);
            }));

            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
}
