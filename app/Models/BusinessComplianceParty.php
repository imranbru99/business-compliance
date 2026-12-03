<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceParty extends Model
{
    protected $table = 'b0932_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'reference_code', 'handler_name', 'source_name'];

    protected $casts = [];
}
