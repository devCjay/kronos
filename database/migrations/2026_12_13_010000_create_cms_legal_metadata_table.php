<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('cms_legal_metadata', function(Blueprint $table){ $table->id(); $table->foreignId('cms_page_id')->unique()->constrained('cms_pages')->cascadeOnDelete(); $table->string('document_version',30)->default('1.0'); $table->date('effective_date'); $table->string('approval_status',20)->default('draft')->index(); $table->foreignId('approved_by')->nullable()->constrained('admins')->nullOnDelete(); $table->timestamp('approved_at')->nullable(); $table->text('approval_note')->nullable(); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('cms_legal_metadata'); }
};
