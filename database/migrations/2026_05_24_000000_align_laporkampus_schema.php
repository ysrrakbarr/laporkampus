<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user')->after('email');
            });
        }

        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('maintenance_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        } elseif (! Schema::hasColumn('categories', 'maintenance_user_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->foreignId('maintenance_user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('facilities')) {
            Schema::create('facilities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('location');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('reports')) {
            Schema::table('reports', function (Blueprint $table) {
                if (! Schema::hasColumn('reports', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
                }

                if (! Schema::hasColumn('reports', 'facility_id')) {
                    $table->foreignId('facility_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
                }

                if (! Schema::hasColumn('reports', 'location')) {
                    $table->string('location')->nullable()->after('description');
                }

                if (! Schema::hasColumn('reports', 'image')) {
                    $table->string('image')->nullable()->after('location');
                }

                if (! Schema::hasColumn('reports', 'admin_note')) {
                    $table->text('admin_note')->nullable()->after('status');
                }

                if (! Schema::hasColumn('reports', 'maintenance_note')) {
                    $table->text('maintenance_note')->nullable()->after('admin_note');
                }
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE reports MODIFY status VARCHAR(30) NOT NULL DEFAULT 'pending'");
            }
        }

        if (! Schema::hasTable('report_histories')) {
            Schema::create('report_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained()->onDelete('cascade');
                $table->string('status');
                $table->text('note')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('report_histories');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('categories');
    }
};
