<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Address;

class Client extends Model
{
    protected $table = "clients";

    protected $fillable = [
        'company_name',
        'client_personal_name',
        'client_phone',
        'client_email',
        'gst_no',
        'pan_no',
        'gst_applicable',
        'payment_terms',
        'billing_person_name',
        'billing_phone',
        'billing_email',
        'billing_address',
        'city',
        'state',
        'country',
        'postal_code'
    ];

    // public function addresses()
    // {
    //     return $this->hasMany(Address::class);
    // }
}
