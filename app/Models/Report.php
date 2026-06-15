<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const STATUSES = ['pending', 'verified', 'rejected', 'on_progress', 'completed'];

    protected $fillable = [
        'user_id',
        'category_id',
        'facility_id',
        'title',
        'description',
        'image',
        'location',
        'status',
        'admin_note',
        'maintenance_note',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function histories()
    {
        return $this->hasMany(ReportHistory::class);
    }

    public function payment()
    {
        return $this->hasOne(MaintenancePayment::class);
    }
}
