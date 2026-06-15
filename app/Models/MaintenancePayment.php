<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenancePayment extends Model
{
    protected $fillable = [
        'report_id',
        'maintenance_user_id',
        'paid_by',
        'material_cost',
        'service_fee',
        'total_amount',
        'status',
        'midtrans_order_id',
        'snap_token',
        'snap_redirect_url',
        'payment_type',
        'transaction_status',
        'fraud_status',
        'midtrans_payload',
        'disbursement_reference',
        'note',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'midtrans_payload' => 'array',
        ];
    }

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function maintenanceUser()
    {
        return $this->belongsTo(User::class, 'maintenance_user_id');
    }

    public function payer()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
