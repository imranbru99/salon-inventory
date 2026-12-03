<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventoryRecord extends Model
{
    protected $table = 'b0685_record';

    protected $fillable = ['sku_code', 'bin_code', 'unit_cost', 'expiry_on', 'service_price', 'sequence_no'];

    protected $casts = ['unit_cost' => 'decimal:2', 'expiry_on' => 'date', 'service_price' => 'decimal:2'];
}
