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
        // 1. Landing Settings (Key-Value)
        if (!Schema::hasTable('landing_settings')) {
            Schema::create('landing_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->longText('value')->nullable();
                $table->string('group', 50)->default('general');
                $table->timestamps();

                $table->index(['group', 'key']);
            });
        }

        // 2. Landing Features
        if (!Schema::hasTable('landing_features')) {
            Schema::create('landing_features', function (Blueprint $table) {
                $table->id();
                $table->string('title', 150);
                $table->string('slug', 150)->nullable();
                $table->text('description');
                $table->string('icon', 100)->default('fas fa-pills');
                $table->string('image_path', 255)->nullable();
                $table->string('image_alt', 150)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }

        // 3. Landing How It Works (Steps)
        if (!Schema::hasTable('landing_steps')) {
            Schema::create('landing_steps', function (Blueprint $table) {
                $table->id();
                $table->integer('step_number')->default(1);
                $table->string('title', 150);
                $table->text('description');
                $table->string('icon', 100)->nullable();
                $table->string('image_path', 255)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }

        // 4. Landing User Benefits
        if (!Schema::hasTable('landing_benefits')) {
            Schema::create('landing_benefits', function (Blueprint $table) {
                $table->id();
                $table->enum('category', ['pasien', 'petugas'])->default('pasien');
                $table->string('title', 150);
                $table->text('description');
                $table->string('icon', 100)->default('fas fa-check-circle');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['category', 'is_active', 'sort_order']);
            });
        }

        // 5. Landing Education Articles
        if (!Schema::hasTable('landing_articles')) {
            Schema::create('landing_articles', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->string('slug', 255)->unique();
                $table->string('category', 100)->default('Edukasi TB');
                $table->text('excerpt')->nullable();
                $table->longText('content');
                $table->string('thumbnail_path', 255)->nullable();
                $table->string('thumbnail_alt', 150)->nullable();
                $table->string('author_name', 150)->default('Tim Medis TB Care UMTAS');
                $table->timestamp('published_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->integer('sort_order')->default(0);
                $table->string('seo_title', 200)->nullable();
                $table->string('seo_description', 300)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['is_published', 'published_at', 'sort_order']);
                $table->index('is_featured');
            });
        }

        // 6. Landing FAQs
        if (!Schema::hasTable('landing_faqs')) {
            Schema::create('landing_faqs', function (Blueprint $table) {
                $table->id();
                $table->string('question', 255);
                $table->text('answer');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }

        // 7. Landing Navigation Items
        if (!Schema::hasTable('landing_nav_items')) {
            Schema::create('landing_nav_items', function (Blueprint $table) {
                $table->id();
                $table->string('label', 100);
                $table->string('url', 255);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_external')->default(false);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_nav_items');
        Schema::dropIfExists('landing_faqs');
        Schema::dropIfExists('landing_articles');
        Schema::dropIfExists('landing_benefits');
        Schema::dropIfExists('landing_steps');
        Schema::dropIfExists('landing_features');
        Schema::dropIfExists('landing_settings');
    }
};
