<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiSupply extends Model
{
    protected $table = 'b0798_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
