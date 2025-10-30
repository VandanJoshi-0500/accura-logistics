<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fleet extends Model
{
    protected $table = "fleets";
    protected $fillable = [
        'vehicle_no',
        'brand_no',
        'fleet_size',
        'fleet_capacity',
        'type_of_fleet',
        'carried_material',
        'rto_permit',
        'rto_expire_date',
        'rto_permit_image',
        'puc_no',
        'puc_expire_date',
        'puc_image',
        'insurence_no',
        'insurence_expire_date',
        'insurence_image',
        'fitness_no',
        'fitness_expire_date',
        'fitness_image',
    ];
}
