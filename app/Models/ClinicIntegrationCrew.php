<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationCrew extends Model
{
    protected $table = 'b0327_crew';

    protected $fillable = ['skill_name', 'review_on', 'overtime_ok', 'shift_name', 'hired_on', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
