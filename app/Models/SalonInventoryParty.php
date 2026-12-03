<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventoryParty extends Model
{
    protected $table = 'b0685_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'handler_name', 'approved_flag', 'sequence_no'];

    protected $casts = ['approved_flag' => 'boolean'];
}
