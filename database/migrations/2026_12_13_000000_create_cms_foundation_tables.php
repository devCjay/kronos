<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_media', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 50)->default('public');
            $table->string('path');
            $table->string('filename');
            $table->string('mime_type', 120);
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->string('checksum', 64)->index();
            $table->foreignId('uploaded_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('route_name')->nullable();
            $table->string('page_type', 30)->default('standard');
            $table->string('status', 20)->default('draft')->index();
            $table->string('locale', 12)->default('en');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('social_title')->nullable();
            $table->text('social_description')->nullable();
            $table->foreignId('social_image_id')->nullable()->constrained('cms_media')->nullOnDelete();
            $table->string('canonical_url')->nullable();
            $table->boolean('robots_index')->default(true);
            $table->boolean('robots_follow')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['slug', 'locale']);
            $table->index(['route_name', 'locale']);
        });

        Schema::create('cms_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_page_id')->constrained('cms_pages')->cascadeOnDelete();
            $table->string('section_key');
            $table->string('component_type');
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->json('content')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
            $table->unique(['cms_page_id', 'section_key']);
            $table->index(['cms_page_id', 'is_enabled', 'sort_order']);
        });

        Schema::create('cms_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_page_id')->constrained('cms_pages')->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->json('snapshot');
            $table->string('change_summary')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['cms_page_id', 'revision_number']);
        });

        Schema::create('cms_media_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_media_id')->constrained('cms_media')->cascadeOnDelete();
            $table->nullableMorphs('usable');
            $table->string('field_name');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['cms_media_id', 'usable_type', 'usable_id', 'field_name'], 'cms_media_usage_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_media_usages');
        Schema::dropIfExists('cms_revisions');
        Schema::dropIfExists('cms_sections');
        Schema::dropIfExists('cms_pages');
        Schema::dropIfExists('cms_media');
    }
};
