<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\CreatedByTrait;

class VehicleDamage extends Model
{
    use CreatedByTrait;

    protected $fillable = [
        'vehicle_id',
        'booking_id',
        'type',
        'location',
        'description',
        'estimated_cost',
        'status'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
