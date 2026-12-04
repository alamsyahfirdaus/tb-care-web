<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodesAndActiveFlagsToScreeningMasterTables extends Migration
{
    /**
     * Add stable codes, input metadata, and active flags cleanly.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('screening_categories')) {
            Schema::table('screening_categories', function (Blueprint $table) {
                if (!Schema::hasColumn('screening_categories', 'code')) {
                    $table->string('code', 50)->nullable()->unique('sc_code_unique')->after('id');
                }
                if (!Schema::hasColumn('screening_categories', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('description');
                }
            });
        }

        if (Schema::hasTable('screening_questions')) {
            Schema::table('screening_questions', function (Blueprint $table) {
                if (!Schema::hasColumn('screening_questions', 'question_code')) {
                    $table->string('question_code', 50)->nullable()->index('sq_qcode_idx')->after('screening_category_id');
                }
                if (!Schema::hasColumn('screening_questions', 'input_type')) {
                    $table->string('input_type', 30)->default('boolean')->after('question');
                }
                if (!Schema::hasColumn('screening_questions', 'is_required')) {
                    $table->boolean('is_required')->default(true)->after('is_critical');
                }
                if (!Schema::hasColumn('screening_questions', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('is_required');
                }
            });

            Schema::table('screening_questions', function (Blueprint $table) {
                $table->unique(['screening_category_id', 'question_code'], 'sq_cat_qcode_unique');
            });
        }

        if (Schema::hasTable('screening_answers')) {
            Schema::table('screening_answers', function (Blueprint $table) {
                if (!Schema::hasColumn('screening_answers', 'question_code')) {
                    $table->string('question_code', 50)->nullable()->index('sa_qcode_idx')->after('screening_question_id');
                }
            });
        }
    }

    /**
     * Reverse master-table additions cleanly.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('screening_answers')) {
            Schema::table('screening_answers', function (Blueprint $table) {
                if (Schema::hasColumn('screening_answers', 'question_code')) {
                    $table->dropIndex('sa_qcode_idx');
                    $table->dropColumn('question_code');
                }
            });
        }

        if (Schema::hasTable('screening_questions')) {
            Schema::table('screening_questions', function (Blueprint $table) {
                if (Schema::hasColumn('screening_questions', 'question_code')) {
                    $table->dropUnique('sq_cat_qcode_unique');
                    $table->dropIndex('sq_qcode_idx');
                }

                $cols = array_values(array_filter([
                    'is_active',
                    'is_required',
                    'input_type',
                    'question_code',
                ], fn ($col) => Schema::hasColumn('screening_questions', $col)));

                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('screening_categories')) {
            Schema::table('screening_categories', function (Blueprint $table) {
                if (Schema::hasColumn('screening_categories', 'code')) {
                    $table->dropUnique('sc_code_unique');
                }

                $cols = array_values(array_filter([
                    'is_active',
                    'code',
                ], fn ($col) => Schema::hasColumn('screening_categories', $col)));

                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
}
