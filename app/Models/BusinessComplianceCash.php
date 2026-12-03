<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceCash extends Model
{
    protected $table = 'b0932_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'net_amount', 'tax_amount', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
