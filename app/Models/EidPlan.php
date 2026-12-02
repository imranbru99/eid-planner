<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EidPlan extends Model
{
    protected $table = 'eid_plans';

    protected $fillable = ['plan_name', 'eid_name', 'prayer_on', 'masjid_name', 'takbir_lead', 'clothes', 'meal_planned', 'note'];

    protected $casts = ['prayer_on' => 'date', 'meal_planned' => 'boolean'];
}
