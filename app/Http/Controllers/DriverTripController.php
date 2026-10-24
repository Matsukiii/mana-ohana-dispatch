<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverTripController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Auth::user()->role !== 'driver', 403, 'Unauthorized');

        $user = Auth::user();
        $filter = $request->query('filter', 'today');
        $selectedDate = $request->query('date', now()->toDateString());

        $query = Trip::where('driver_id', $user->id)->with('patient');

        if ($filter === 'today') {
            $query->whereDate('scheduled_at', $selectedDate)
                  ->whereIn('status', ['assigned', 'en_route', 'arrived', 'in_transit']);
        } elseif ($filter === 'in_progress') {
            $query->whereIn('status', ['en_route', 'arrived', 'in_transit']);
        } elseif ($filter === 'history') {
            $query->whereIn('status', ['completed', 'cancelled']);
        }

        $trips = $query->orderBy('scheduled_at', 'asc')->get();

        return view('driver', compact('user', 'trips', 'filter', 'selectedDate'));
    }
}