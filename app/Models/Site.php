<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $primaryKey = "Site_id";

    protected $fillable = [
        'Site_name',
        'site_name',
        'start_date',
        'end_date',
        'location',
        'budget',
        'progress',
        'site_engineer_id',
        'site_supervisor_id',
    ];

    public function siteEngineer()
    {
        return $this->belongsTo(User::class, 'site_engineer_id');
    }

    public function siteSupervisor()
    {
        return $this->belongsTo(User::class, 'site_supervisor_id');
    }

    public function tasks()
    {
        return $this->hasMany(SiteTask::class, 'site_id', 'Site_id');
    }

    public function expenses()
    {
        return $this->hasMany(SiteExpense::class, 'site_id', 'Site_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'site_id', 'Site_id');
    }

   
    public function getProgressPercentageAttribute()
    {
        $total = $this->tasks->count();
        if ($total > 0) {
            $completed = $this->tasks->where('status', 'completed')->count();
            return (int) round(($completed / $total) * 100);
        }

        return (int) ($this->progress ?? 0);
    }
}