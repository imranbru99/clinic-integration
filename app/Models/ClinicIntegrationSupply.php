<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicIntegrationSupply extends Model
{
    protected $table = 'b0327_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
