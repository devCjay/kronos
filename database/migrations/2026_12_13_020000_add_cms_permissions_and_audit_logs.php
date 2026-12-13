<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->json('cms_permissions')->nullable()->after('status');
        });

        Schema::create('cms_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('cms_page_id')->nullable()->constrained('cms_pages')->nullOnDelete();
            $table->foreignId('cms_revision_id')->nullable()->constrained('cms_revisions')->nullOnDelete();
            $table->string('action', 80)->index();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();
            $table->string('change_summary')->nullable();
            $table->json('context')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
            $table->index(['cms_page_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_audit_logs');
        Schema::table('admins', fn (Blueprint $table) => $table->dropColumn('cms_permissions'));
    }
};
