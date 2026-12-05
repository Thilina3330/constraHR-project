<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'site_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'method',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get the employee associated with this attendance record.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the site associated with this attendance record.
     */
    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'Site_id');
    }
}
