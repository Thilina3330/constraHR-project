<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $primaryKey = 'Site_id';

    protected $fillable = [
        'Site_name',
        'start_date',
        'end_date',
        'location',
        'site_engineer_id',
    ];

}
