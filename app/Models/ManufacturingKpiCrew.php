<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingKpiCrew extends Model
{
    protected $table = 'b0193_crew';

    protected $fillable = ['role_title', 'shift_name', 'station_name', 'skill_name', 'badge_code', 'crew_note'];

    protected $casts = [];
}
