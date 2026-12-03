<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventorySupply extends Model
{
    protected $table = 'b0685_supply';

    protected $fillable = ['item_name', 'pack_qty', 'contact_name', 'min_order', 'contract_until', 'warehouse_name'];

    protected $casts = ['contract_until' => 'date'];
}
