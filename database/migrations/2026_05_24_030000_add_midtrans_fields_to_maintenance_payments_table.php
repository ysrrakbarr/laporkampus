<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('maintenance_payments', 'midtrans_order_id')) {
                $table->string('midtrans_order_id')->nullable()->unique()->after('status');
            }

            if (! Schema::hasColumn('maintenance_payments', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('midtrans_order_id');
            }

            if (! Schema::hasColumn('maintenance_payments', 'snap_redirect_url')) {
                $table->string('snap_redirect_url')->nullable()->after('snap_token');
            }

            if (! Schema::hasColumn('maintenance_payments', 'payment_type')) {
                $table->string('payment_type')->nullable()->after('snap_redirect_url');
            }

            if (! Schema::hasColumn('maintenance_payments', 'transaction_status')) {
                $table->string('transaction_status')->nullable()->after('payment_type');
            }

            if (! Schema::hasColumn('maintenance_payments', 'fraud_status')) {
                $table->string('fraud_status')->nullable()->after('transaction_status');
            }

            if (! Schema::hasColumn('maintenance_payments', 'midtrans_payload')) {
                $table->json('midtrans_payload')->nullable()->after('fraud_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_payments', function (Blueprint $table) {
            foreach ([
                'midtrans_payload',
                'fraud_status',
                'transaction_status',
                'payment_type',
                'snap_redirect_url',
                'snap_token',
                'midtrans_order_id',
            ] as $column) {
                if (Schema::hasColumn('maintenance_payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
