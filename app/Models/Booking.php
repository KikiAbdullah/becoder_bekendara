<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\CreatedByTrait;

class Booking extends Model
{
    use SoftDeletes, CreatedByTrait;

    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'price',
        'dp_amount',
        'total_paid',
        'deposit',
        'status',
        'payment_status',
        'notes',
        'pickup_time',
        'pickup_by',
        'pickup_km',
        'pickup_fuel',
        'pickup_photo_front',
        'pickup_photo_left',
        'pickup_photo_right',
        'pickup_photo_back',
        'pickup_video',
        'return_time',
        'return_by',
        'return_km',
        'return_fuel',
        'return_photo_front',
        'return_photo_left',
        'return_photo_right',
        'return_photo_back',
        'return_video',
        'penalty',
        'penalty_reason'
    ];

    protected $dates = ['start_date', 'end_date', 'pickup_time', 'return_time'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function pickupStaff()
    {
        return $this->belongsTo(User::class, 'pickup_by');
    }

    public function returnStaff()
    {
        return $this->belongsTo(User::class, 'return_by');
    }
}
