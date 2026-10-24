<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'patient_id',
        'driver_id',
        'pickup_address',
        'dropoff_address',
        'scheduled_at',
        'status',
        'trip_notes',
        'en_route_at',
        'arrived_at',
        'actual_pickup_at',
        'actual_dropoff_at',
        'completed_at',
        'cancelled_at',
        'odometer_start',
        'odometer_end',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'en_route_at' => 'datetime',
        'arrived_at' => 'datetime',
        'actual_pickup_at' => 'datetime',
        'actual_dropoff_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function patient()   
    {
        return $this->belongsTo(Patient::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}