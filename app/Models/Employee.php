<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'qr_id',
        'qr_code',
        'name',
        'phone',
        'nic',
        'role',
        'designation',
        'daily_wage',
        'site_id',
        'joined_date',
        'emergency_contact',
        'address',
        'status',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'Site_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getEmployeeCodeAttribute()
    {
        return $this->employee_id ?? ('EMP-' . str_pad($this->id, 4, '0', STR_PAD_LEFT));
    }
}