<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceDiary extends Model
{
    protected $table = 'b0932_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'severity', 'cost_impact', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
