<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceSupply extends Model
{
    protected $table = 'b0932_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'last_cost', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
