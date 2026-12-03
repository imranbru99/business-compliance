<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceRecord extends Model
{
    protected $table = 'b0932_record';

    protected $fillable = ['control_name', 'rule_ref', 'passed_check', 'job_title', 'client_name', 'balance_due'];

    protected $casts = ['passed_check' => 'boolean', 'balance_due' => 'decimal:2'];
}
