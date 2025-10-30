<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = "vendors";

    protected $fillable = [
        'company_name',
        'contact_person_name',
        'phone_no',
        'mobile_no',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'payment_terms',
        'gst_no',
        'add_fleet',
        'fleet_size',
        'fleet_capacity',
        'quantity',
        'supplier',
        'vehicle_type',
        'pan_no',
        'tds_applicable'
    ];
}
