<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'driver',
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Driver added successfully!');
    }

    public function toggleStatus(User $driver)
    {
        $driver->is_active = !$driver->is_active;
        $driver->save();

        return redirect()->back()->with('success', 'Driver status updated successfully.');
    }
}