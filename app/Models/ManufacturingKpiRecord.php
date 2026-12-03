<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingKpiRecord extends Model
{
    protected $table = 'b0193_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'location_name', 'quantity_count'];

    protected $casts = [];
}
