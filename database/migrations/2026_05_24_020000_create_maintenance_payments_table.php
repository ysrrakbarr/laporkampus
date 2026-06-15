<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'payout_method')) {
                $table->string('payout_method')->nullable()->after('role');
            }

            if (! Schema::hasColumn('users', 'payout_account_name')) {
                $table->string('payout_account_name')->nullable()->after('payout_method');
            }

            if (! Schema::hasColumn('users', 'payout_account_number')) {
                $table->string('payout_account_number')->nullable()->after('payout_account_name');
            }
        });

        if (! Schema::hasTable('maintenance_payments')) {
            Schema::create('maintenance_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->unique()->constrained()->onDelete('cascade');
                $table->foreignId('maintenance_user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedBigInteger('material_cost')->default(0);
                $table->unsignedBigInteger('service_fee')->default(0);
                $table->unsignedBigInteger('total_amount')->default(0);
                $table->string('status')->default('pending');
                $table->string('disbursement_reference')->nullable();
                $table->text('note')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_payments');

        Schema::table('users', function (Blueprint $table) {
            foreach (['payout_account_number', 'payout_account_name', 'payout_method'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
