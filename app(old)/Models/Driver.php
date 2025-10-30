<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $table = "drivers";

    protected $fillable = [
        'driver_name',
        'phone_no',
        'mobile_no',
        'dl_image',
        'dl_expiry',
        'aadhar_no',
        'aadhar_image',
        'salary',
        'bank_name',
        'account_number',
        'account_holder_name',
        'branch_name',
        'driver_type',
        'ifsc_code',
        'reference_person_name',
        'reference_person_number'
    ];

}
