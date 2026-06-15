<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang diizinkan untuk diisi (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'nim',
        'email',
        'email_verified_at',
        'password',
        'role',
        'payout_method',
        'payout_account_name',
        'payout_account_number',
    ];

    /**
     * Kolom yang disembunyikan saat data diubah jadi JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Format otomatis untuk kolom tertentu
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Mengenkripsi password otomatis
        ];
    }

    /**
     * Menghubungkan User ke Laporan (Satu mahasiswa bisa membuat banyak laporan)
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function maintenanceCategories()
    {
        return $this->hasMany(Category::class, 'maintenance_user_id');
    }

    public function maintenancePayments()
    {
        return $this->hasMany(MaintenancePayment::class, 'maintenance_user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMaintenance(): bool
    {
        return $this->role === 'maintenance';
    }
}
