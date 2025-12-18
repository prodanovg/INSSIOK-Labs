<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'mechanic_name',
        'client_name',
        'car_model',
        'license_plate',
        'description',
        'price',
        'start_date',
        'end_date',
    ];
}
