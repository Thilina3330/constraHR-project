<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'site_id',
        'month',
        'year',
        'days_worked',
        'daily_wage',
        'basic_salary',
        'overtime_hours',
        'overtime_pay',
        'overtime_amount',
        'site_allowance',
        'transport_allowance',
        'attendance_bonus',
        'epf',
        'etf',
        'no_pay_deduction',
        'advance_deduction',
        'other_deductions',
        'deductions',
        'net_salary',
        'status',
        'paid_at',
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
