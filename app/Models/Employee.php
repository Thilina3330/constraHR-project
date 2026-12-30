<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'qr_id',
        'qr_code',
        'name',
        'phone',
        'role',
        'designation',
        'daily_wage',
        'site_id',
        'joined_date',
        'status',
    ];

    
    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'Site_id');
    }
}