<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Connection extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'connections';
    protected $fillable   = ['farmer_id', 'power_zone_id', 'allocated_kw', 'status', 'connected_date'];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function powerZone()
    {
        return $this->belongsTo(PowerZone::class, 'power_zone_id');
    }
}
