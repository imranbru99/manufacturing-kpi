<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingKpiDiary extends Model
{
    protected $table = 'b0193_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'severity', 'witness_name', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}
