<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiCrew extends Model
{
    protected $table = 'b0798_crew';

    protected $fillable = ['station_name', 'emergency_name', 'language_name', 'shift_name', 'hired_on', 'active_crew'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
