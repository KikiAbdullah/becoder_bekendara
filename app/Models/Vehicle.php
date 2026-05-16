<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\CreatedByTrait;

class Vehicle extends Model
{
    use SoftDeletes, CreatedByTrait;

    protected $fillable = [
        'plate_number',
        'brand',
        'type',
        'transmission',
        'fuel_type',
        'seat_capacity',
        'photo_front',
        'photo_left',
        'photo_right',
        'photo_back',
        'video',
        'year',
        'tax_expiry_date',
        'stnk_expiry_date',
        'color',
        'engine_number',
        'chassis_number',
        'current_km',
        'maintenance_interval_km',
        'rental_price',
        'status'
    ];

    protected $dates = ['tax_expiry_date', 'stnk_expiry_date', 'deleted_at'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function damages()
    {
        return $this->hasMany(VehicleDamage::class);
    }

    public function getNeedsMaintenanceAttribute()
    {
        $lastMaintenance = $this->maintenances()->where('status', 'completed')->orderBy('km_at_maintenance', 'desc')->first();
        $lastKm = $lastMaintenance ? $lastMaintenance->km_at_maintenance : 0;
        
        return ($this->current_km - $lastKm) >= $this->maintenance_interval_km;
    }

    public function getTaxStatusAttribute()
    {
        if (!$this->tax_expiry_date) return 'Unknown';
        
        $expiry = \Carbon\Carbon::parse($this->tax_expiry_date);
        $now = \Carbon\Carbon::now();
        
        if ($now->gt($expiry)) return 'Expired';
        if ($now->diffInDays($expiry) <= 30) return 'Expiring Soon';
        
        return 'Active';
    }
}
