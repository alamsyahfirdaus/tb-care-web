<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddQueryPerformanceIndexesToScreeningsTable extends Migration
{
    /**
     * Check whether an index exists on screenings in current DB connection.
     */
    private function indexExists(string $indexName): bool
    {
        $dbName = DB::getDatabaseName();
        $rows = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$dbName, 'screenings', $indexName]
        );

        return !empty($rows);
    }

    /**
     * Run additive non-duplicate performance indexes for Dashboard, Analytics, Web Screening & Report queries.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('screenings')) {
            return;
        }

        if (!$this->indexExists('screenings_pkm_status_screened_idx')) {
            Schema::table('screenings', function (Blueprint $table) {
                $table->index(['puskesmas_id', 'status', 'screened_at'], 'screenings_pkm_status_screened_idx');
            });
        }

        if (!$this->indexExists('screenings_pkm_screened_idx')) {
            Schema::table('screenings', function (Blueprint $table) {
                $table->index(['puskesmas_id', 'screened_at'], 'screenings_pkm_screened_idx');
            });
        }

        if (!$this->indexExists('screenings_status_screened_idx')) {
            Schema::table('screenings', function (Blueprint $table) {
                $table->index(['status', 'screened_at'], 'screenings_status_screened_idx');
            });
        }

        if (!$this->indexExists('screenings_created_at_idx')) {
            Schema::table('screenings', function (Blueprint $table) {
                $table->index(['created_at'], 'screenings_created_at_idx');
            });
        }
    }

    /**
     * Check whether screenings has another index whose first column is puskesmas_id
     * besides the custom composite indexes added by this migration.
     */
    private function hasOtherPuskesmasLeadingIndex(): bool
    {
        $dbName = DB::getDatabaseName();
        $rows = DB::select(
            "SELECT 1 FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'screenings'
               AND SEQ_IN_INDEX = 1 AND COLUMN_NAME = 'puskesmas_id'
               AND INDEX_NAME NOT IN ('screenings_pkm_status_screened_idx', 'screenings_pkm_screened_idx')
             LIMIT 1",
            [$dbName]
        );

        return !empty($rows);
    }

    /**
     * Reverse performance indexes cleanly.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('screenings')) {
            return;
        }

        // Ensure InnoDB FK on puskesmas_id always retains a backing index before dropping composite indexes
        if (!$this->hasOtherPuskesmasLeadingIndex()) {
            Schema::table('screenings', function (Blueprint $table) {
                $table->index(['puskesmas_id'], 'screenings_puskesmas_id_foreign');
            });
        }

        $indexes = [
            'screenings_created_at_idx',
            'screenings_status_screened_idx',
            'screenings_pkm_screened_idx',
            'screenings_pkm_status_screened_idx',
        ];

        foreach ($indexes as $indexName) {
            if ($this->indexExists($indexName)) {
                Schema::table('screenings', function (Blueprint $table) use ($indexName) {
                    $table->dropIndex($indexName);
                });
            }
        }
    }
}
