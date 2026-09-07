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
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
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