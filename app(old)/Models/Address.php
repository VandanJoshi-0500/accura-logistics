<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Client;

class Address extends Model
{
    protected $fillable = [
        'client_id',
        'type',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'contact_person_name',
        'phone',
        'email',
        'postal_code',
        'country',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
