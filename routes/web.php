<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trip;
use App\Models\User;
use App\Models\Patient;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DriverTripController;

// --- AUTHENTICATION ROUTES ---
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Added active account check during login
    if (Auth::attempt(array_merge($credentials, ['is_active' => true]))) {
        $request->session()->regenerate();
        return Auth::user()->role === 'admin' ? redirect('/dispatch') : redirect('/driver');
    }

    return back()->withErrors(['email' => 'Invalid credentials or your account is deactivated.']);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});

// --- SECURED ROUTES ---
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return Auth::user()->role === 'admin' ? redirect('/dispatch') : redirect('/driver');
    });

    // === DISPATCHER ONLY ROUTES ===
    Route::prefix('dispatch')->group(function () {
        Route::get('/', function (Request $request) {
        abort_if(Auth::user()->role !== 'admin', 403, 'Unauthorized');

        $scope = $request->query('scope', 'today'); // Default view is 'today'
        $selectedDate = $request->query('date', now()->toDateString());

        // Build Unassigned Trips Query based on filter
        $unassignedQuery = Trip::with('patient')
            ->whereNull('driver_id')
            ->where('status', 'pending');

        if ($scope === 'today') {
            $unassignedQuery->whereDate('scheduled_at', now()->toDateString());
        } elseif ($scope === 'date') {
            $unassignedQuery->whereDate('scheduled_at', $selectedDate);
        }
        // If $scope === 'all', no date constraint is applied (fetches all pending backlogs)

        $unassignedTrips = $unassignedQuery->orderBy('scheduled_at', 'asc')->get();

        // Active drivers for the Dispatch Board cards
        $activeDrivers = User::where('role', 'driver')
                ->where('is_active', true)
                ->with(['assignedTrips' => function($q) use ($selectedDate, $scope) {
                    $q->with('patient')
                    ->when($scope !== 'all', function($query) use ($selectedDate) {
                        $query->whereDate('scheduled_at', $selectedDate);
                    })
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->orderBy('scheduled_at');
                }])->get();

            $allDrivers = User::where('role', 'driver')->get();
            $patients = Patient::orderBy('first_name')->get();

            return view('dispatch', compact('unassignedTrips', 'activeDrivers', 'allDrivers', 'patients', 'selectedDate', 'scope'));
        });

        Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');

        // Toggle Driver Active Status (Disable/Enable)
        Route::patch('/drivers/{driver}/toggle-status', [DriverController::class, 'toggleStatus'])
            ->name('drivers.toggle-status');

        Route::post('/assign/{trip}', function (Trip $trip, Request $request) {
            $trip->update(['driver_id' => $request->driver_id, 'status' => 'assigned']);
            return redirect()->back();
        });

        // Unassign Driver from Trip
        Route::patch('/unassign/{trip}', function (Trip $trip) {
            $trip->update(['driver_id' => null, 'status' => 'pending']);
            return redirect()->back();
        })->name('trips.unassign');

        Route::post('/trips', function (Request $request) {
            $data = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'pickup_address' => 'required|string|max:255',
                'dropoff_address' => 'required|string|max:255',
                'scheduled_at' => 'required|date',
                'driver_id' => 'nullable|exists:users,id',
                'trip_notes' => 'nullable|string',
            ]);
            $data['status'] = $request->filled('driver_id') ? 'assigned' : 'pending';
            Trip::create($data);
            return redirect()->back();
        });

        Route::post('/patients', function (Request $request) {
            $data = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'notes' => 'nullable|string',
            ]);
            $data['requires_wheelchair'] = $request->boolean('requires_wheelchair');
            Patient::create($data);
            return redirect()->back();
        });

        Route::post('/cancel/{trip}', function (Trip $trip) {
            $trip->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
            return redirect()->back();
        });
    });

    // === HISTORY ROUTE (WITH DATE FILTER) ===
    Route::get('/history', function (Request $request) {
        abort_if(Auth::user()->role !== 'admin', 403, 'Unauthorized');

        $selectedDate = $request->query('date');

        $query = Trip::with(['patient', 'driver'])->whereIn('status', ['completed', 'cancelled']);

        if ($selectedDate) {
            $query->whereDate('scheduled_at', $selectedDate);
        }

        $completedTrips = $query->orderByDesc('scheduled_at')->get();

        return view('history', compact('completedTrips', 'selectedDate'));
    });

    // === DRIVER ONLY ROUTES ===
    Route::get('/driver', [DriverTripController::class, 'index'])->name('driver.dashboard');

    // Live Timestamp Logger for Driver Actions
    Route::post('/driver/update/{trip}', function (Trip $trip, Request $request) {
        $status = $request->status;
        $data = ['status' => $status];

        if ($status === 'en_route') {
            $data['en_route_at'] = now();
        } elseif ($status === 'arrived') {
            $data['arrived_at'] = now();
        } elseif ($status === 'in_transit') {
            $data['actual_pickup_at'] = now();
            $data['pickup_at'] = now();
        } elseif ($status === 'completed') {
            $data['actual_dropoff_at'] = now();
            $data['dropoff_at'] = now();
            $data['completed_at'] = now();
        }

        $trip->update($data);
        return redirect()->back();
    });
});