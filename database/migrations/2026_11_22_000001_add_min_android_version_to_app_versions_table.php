<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('app_versions')) {
            Schema::table('app_versions', function (Blueprint $table) {
                if (!Schema::hasColumn('app_versions', 'min_android_version')) {
                    $table->string('min_android_version', 100)->nullable()->after('min_supported_version_code');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('app_versions')) {
            Schema::table('app_versions', function (Blueprint $table) {
                if (Schema::hasColumn('app_versions', 'min_android_version')) {
                    $table->dropColumn('min_android_version');
                }
            });
        }
    }
};
