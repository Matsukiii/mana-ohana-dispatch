<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\User;

Route::get('/', function () {
    return redirect('/dispatch'); // Auto-redirect to the dispatch board
});

// --- DISPATCHER ROUTES ---
Route::get('/dispatch', function () {
    $unassignedTrips = Trip::with('patient')->whereNull('driver_id')->orderBy('scheduled_at')->get();
    $drivers = User::where('role', 'driver')->with(['assignedTrips' => function($q) {
        $q->with('patient')->orderBy('scheduled_at');
    }])->get();
    
    return view('dispatch', compact('unassignedTrips', 'drivers'));
});

Route::post('/dispatch/assign/{trip}', function (Trip $trip, Request $request) {
    $trip->update([
        'driver_id' => $request->driver_id,
        'status' => 'assigned'
    ]);
    return redirect()->back();
});

// --- DRIVER APP ROUTES ---
Route::get('/driver/{user}', function (User $user) {
    $trips = $user->assignedTrips()->with('patient')->orderBy('scheduled_at')->get();
    return view('driver', compact('user', 'trips'));
});

Route::post('/driver/update/{trip}', function (App\Models\Trip $trip, Illuminate\Http\Request $request) {
    $data = ['status' => $request->status];

    if ($request->status === 'in_transit') {
        $data['actual_pickup_at'] = now();
        $data['odometer_start'] = $request->odometer;
    }

    if ($request->status === 'completed') {
        $data['actual_dropoff_at'] = now();
        $data['odometer_end'] = $request->odometer;
    }

    $trip->update($data);
    return redirect()->back();
});

Route::post('/dispatch/trips', function (Request $request) {
    $data = $request->validate([
        'patient_id'       => 'required|exists:patients,id',
        'pickup_address'   => 'required|string|max:255',
        'dropoff_address'  => 'required|string|max:255',
        'scheduled_at'     => 'required|date',
        'driver_id'        => 'nullable|exists:users,id',
        'trip_notes'       => 'nullable|string',
    ]);

    $data['status'] = $request->filled('driver_id') ? 'assigned' : 'pending';

    Trip::create($data);

    return redirect('/dispatch');
});

Route::get('/dispatch', function () {
    $unassignedTrips = Trip::with('patient')->whereNull('driver_id')->orderBy('scheduled_at')->get();
    $drivers = User::where('role', 'driver')->with(['assignedTrips' => function($q) {
        $q->with('patient')->orderBy('scheduled_at');
    }])->get();
    $patients = \App\Models\Patient::orderBy('first_name')->get();
    
    return view('dispatch', compact('unassignedTrips', 'drivers', 'patients'));
});

Route::post('/dispatch/patients', function (Illuminate\Http\Request $request) {
    $data = $request->validate([
        'first_name'          => 'required|string|max:255',
        'last_name'           => 'required|string|max:255',
        'phone'               => 'nullable|string|max:20',
        'notes'               => 'nullable|string',
    ]);

    // Convert the checkbox into a true/false boolean
    $data['requires_wheelchair'] = $request->boolean('requires_wheelchair');

    \App\Models\Patient::create($data);

    return redirect('/dispatch');
});