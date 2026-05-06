<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Bill extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'bills';
    protected $fillable   = ['farmer_id', 'units_consumed', 'amount', 'billing_month', 'status'];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }
}
