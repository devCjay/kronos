<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'theme_preference')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('theme_preference', 10)->nullable()->after('lang');
            });
        }

        if (Schema::hasTable('admins') && ! Schema::hasColumn('admins', 'theme_preference')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('theme_preference', 10)->nullable()->after('lang');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'theme_preference')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('theme_preference'));
        }

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'theme_preference')) {
            Schema::table('admins', fn (Blueprint $table) => $table->dropColumn('theme_preference'));
        }
    }
};
