<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleKpiDiary extends Model
{
    protected $table = 'b0798_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_at', 'entry_body', 'severity', 'minutes_spent'];

    protected $casts = ['happened_at' => 'datetime'];
}
