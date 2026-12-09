<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'site_id',
        'month',
        'days_worked',
        'daily_wage',
        'overtime_amount',
        'deductions',
        'net_salary',
        'status',
        'paid_date',
        'notes',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'Site_id');
    }
}