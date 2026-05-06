<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class PowerZone extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'power_zones';
    protected $fillable   = ['name', 'location', 'capacity_kw', 'status'];
}
