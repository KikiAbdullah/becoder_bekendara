<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\CreatedByTrait;

class Customer extends Model
{
    use SoftDeletes, CreatedByTrait;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'ktp_number',
        'ktp_photo',
        'sim_number',
        'sim_photo',
        'is_blacklisted',
        'notes'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
