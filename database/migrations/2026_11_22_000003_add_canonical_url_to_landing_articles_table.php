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
        if (Schema::hasTable('landing_articles') && !Schema::hasColumn('landing_articles', 'canonical_url')) {
            Schema::table('landing_articles', function (Blueprint $table) {
                $table->string('canonical_url', 255)->nullable()->after('seo_description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('landing_articles') && Schema::hasColumn('landing_articles', 'canonical_url')) {
            Schema::table('landing_articles', function (Blueprint $table) {
                $table->dropColumn('canonical_url');
            });
        }
    }
};
