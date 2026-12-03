<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventoryCash extends Model
{
    protected $table = 'b0685_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
