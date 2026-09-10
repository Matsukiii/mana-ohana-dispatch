<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mana Ohana - Dispatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Top Action Bar -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Mana Ohana Dispatch Board</h1>
            <div class="flex gap-3">
                <button onclick="document.getElementById('newPatientModal').classList.remove('hidden')" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded shadow">
                    + New Patient
                </button>
                <button onclick="document.getElementById('newTripModal').classList.remove('hidden')" 
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow">
                    + New Trip
                </button>
            </div>
        </div>

        <!-- Simple Modal -->
        <div id="newTripModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Schedule New NEMT Trip</h3>
                
                <form action="/dispatch/trips" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Patient</label>
                        <select name="patient_id" class="w-full border rounded p-2 text-sm" required>
                            <option value="">Select patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pickup Address</label>
                        <input type="text" name="pickup_address" class="w-full border rounded p-2 text-sm" placeholder="123 Main St, Honolulu" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Dropoff Address</label>
                        <input type="text" name="dropoff_address" class="w-full border rounded p-2 text-sm" placeholder="Clinic / Hospital name & address" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Scheduled Time</label>
                        <input type="datetime-local" name="scheduled_at" class="w-full border rounded p-2 text-sm" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Assign Driver (Optional)</label>
                        <select name="driver_id" class="w-full border rounded p-2 text-sm">
                            <option value="">Leave Unassigned</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Special Notes</label>
                        <input type="text" name="trip_notes" class="w-full border rounded p-2 text-sm" placeholder="Wheelchair required, gate code, etc.">
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" onclick="document.getElementById('newTripModal').classList.add('hidden')" 
                                class="px-4 py-2 rounded bg-gray-200 text-gray-700 text-sm">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700">Save & Schedule</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Unassigned Column -->
            <div class="bg-white rounded-lg shadow p-4 border-t-4 border-red-500">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Unassigned Trips</h2>
                @foreach($unassignedTrips as $trip)
                    <div class="border border-gray-200 rounded p-4 mb-4 bg-gray-50">
                        <p class="font-bold text-lg">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                        <p class="text-sm text-gray-600 mt-1">Pickup: {{ $trip->pickup_address }}</p>
                        <p class="text-sm text-gray-600">Dropoff: {{ $trip->dropoff_address }}</p>
                        <p class="text-sm font-semibold text-blue-600 mt-2">Time: {{ $trip->scheduled_at->format('g:i A') }}</p>
                        
                        <form action="/dispatch/assign/{{ $trip->id }}" method="POST" class="mt-3 flex gap-2">
                            @csrf
                            <select name="driver_id" class="border rounded p-1 flex-1 text-sm">
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Assign</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Driver Columns -->
            @foreach($drivers as $driver)
                <div class="bg-white rounded-lg shadow p-4 border-t-4 border-blue-500">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-700">{{ $driver->name }}</h2>
                        <a href="/driver/{{ $driver->id }}" target="_blank" class="text-sm text-blue-500 underline">View App</a>
                    </div>
                    
                    @foreach($driver->assignedTrips as $trip)
                        <div class="border border-gray-200 rounded p-4 mb-4 
                            {{ $trip->status === 'completed' ? 'bg-green-50 opacity-60' : 'bg-white' }}">
                            
                            <div class="flex justify-between items-start mb-2">
                                <p class="font-bold">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                                <span class="text-xs px-2 py-1 rounded-full bg-gray-200 uppercase tracking-wide">{{ str_replace('_', ' ', $trip->status) }}</span>
                            </div>
                            
                            <p class="text-sm text-gray-600">From: {{ $trip->pickup_address }}</p>
                            <p class="text-sm text-gray-600">To: {{ $trip->dropoff_address }}</p>
                            <p class="text-sm font-semibold text-blue-600 mt-2">Time: {{ $trip->scheduled_at->format('g:i A') }}</p>
                        </div>
                    @endforeach
                </div>
            @endforeach

        </div>
    </div>
    
    <div id="newPatientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Add New Patient</h3>
            
            <form action="/dispatch/patients" method="POST" class="space-y-3">
                @csrf
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">First Name</label>
                        <input type="text" name="first_name" class="w-full border rounded p-2 text-sm" required>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Last Name</label>
                        <input type="text" name="last_name" class="w-full border rounded p-2 text-sm" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Phone Number</label>
                    <input type="text" name="phone" class="w-full border rounded p-2 text-sm" placeholder="808-555-0000">
                </div>

                <div class="flex items-center gap-2 mt-4 mb-2 p-3 bg-gray-50 border rounded">
                    <input type="checkbox" name="requires_wheelchair" id="wheelchair_check" value="1" class="w-5 h-5 text-blue-600">
                    <label for="wheelchair_check" class="text-sm font-semibold text-gray-800">Requires Wheelchair Accessible Vehicle</label>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Medical/Location Notes</label>
                    <input type="text" name="notes" class="w-full border rounded p-2 text-sm" placeholder="Oxygen tank, gate code, etc.">
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('newPatientModal').classList.add('hidden')" 
                            class="px-4 py-2 rounded bg-gray-200 text-gray-700 text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700">Save Patient</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        setInterval(() => {
            const modal = document.getElementById('newTripModal');
            if (modal && modal.classList.contains('hidden')) {
                window.location.reload();
            }   
        }, 15000);
    </script>
</body>
</html>