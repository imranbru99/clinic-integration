<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationDiary extends Model
{
    protected $table = 'b0327_diary';

    protected $fillable = ['next_step', 'happened_at', 'entry_body', 'severity', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
