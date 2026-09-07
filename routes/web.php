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

Route::post('/driver/update/{trip}', function (Trip $trip, Request $request) {
    $trip->update(['status' => $request->status]);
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