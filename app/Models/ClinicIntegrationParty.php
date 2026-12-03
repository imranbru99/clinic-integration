<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationParty extends Model
{
    protected $table = 'b0327_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'opened_on', 'window_end'];

    protected $casts = ['next_visit' => 'date', 'opened_on' => 'date', 'window_end' => 'datetime'];
}
