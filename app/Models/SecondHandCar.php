<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecondHandCar extends Model
{
    protected $fillable = [
    'brand', 'model', 'year', 'mileage', 'engine_volume',
    'fuel_type', 'transmission', 'price', 'color',
];
    //
}
