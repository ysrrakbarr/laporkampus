<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'maintenance_user_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->foreignId('maintenance_user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'maintenance_user_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropConstrainedForeignId('maintenance_user_id');
            });
        }
    }
};
