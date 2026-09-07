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
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Mana Ohana Dispatch Board</h1>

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
</body>
</html>