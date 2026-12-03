<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonInventoryCrew extends Model
{
    protected $table = 'b0685_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hours_week', 'active_crew', 'skill_name', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
