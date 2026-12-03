<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingKpiParty extends Model
{
    protected $table = 'b0193_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'owner_name', 'priority_band', 'tax_amount'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
