<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\CreatedByTrait;

class Maintenance extends Model
{
    use CreatedByTrait;

    protected $fillable = [
        'vehicle_id',
        'title',
        'description',
        'date',
        'km_at_maintenance',
        'cost',
        'status'
    ];

    protected $dates = ['date'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
