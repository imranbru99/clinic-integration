<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationRecord extends Model
{
    protected $table = 'b0327_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'priority_band', 'channel_name', 'balance_due'];

    protected $casts = ['fee_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
