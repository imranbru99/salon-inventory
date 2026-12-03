<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventoryDiary extends Model
{
    protected $table = 'b0685_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
