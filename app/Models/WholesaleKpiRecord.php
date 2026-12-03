<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiRecord extends Model
{
    protected $table = 'b0798_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'tax_amount', 'source_name', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
