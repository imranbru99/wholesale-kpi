<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiParty extends Model
{
    protected $table = 'b0798_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'quantity_count', 'handler_name', 'condition_note'];

    protected $casts = [];
}
