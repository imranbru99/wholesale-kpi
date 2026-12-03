<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiCash extends Model
{
    protected $table = 'b0798_cash';

    protected $fillable = ['reference_code', 'chase_on', 'late_fee', 'money_note', 'issued_on', 'net_amount'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2', 'issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
