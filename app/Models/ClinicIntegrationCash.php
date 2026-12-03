<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationCash extends Model
{
    protected $table = 'b0327_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'money_note', 'issued_on', 'net_amount'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
