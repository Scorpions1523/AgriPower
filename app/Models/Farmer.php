<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Farmer extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'farmers';
    protected $fillable   = ['name', 'phone', 'address', 'power_zone_id'];

    public function powerZone()
    {
        return $this->belongsTo(PowerZone::class, 'power_zone_id');
    }

    public function connections()
    {
        return $this->hasMany(Connection::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
