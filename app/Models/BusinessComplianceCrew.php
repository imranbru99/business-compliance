<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessComplianceCrew extends Model
{
    protected $table = 'b0932_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'active_crew', 'station_name', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
