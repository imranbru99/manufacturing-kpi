<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingKpiCash extends Model
{
    protected $table = 'b0193_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'method_name', 'receipt_sent', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
