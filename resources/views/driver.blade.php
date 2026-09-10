<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver App - {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto bg-white min-h-screen shadow-lg border-x">
        
        <div class="bg-blue-800 text-white p-4 shadow-md sticky top-0">
            <h1 class="text-xl font-bold">Today's Manifest</h1>
            <p class="text-sm opacity-80">{{ $user->name }}</p>
        </div>

        <div class="p-4">
            @foreach($trips as $trip)
                <div class="border-2 rounded-xl p-4 mb-4 shadow-sm 
                    {{ $trip->status === 'completed' ? 'border-green-300 bg-green-50' : 'border-gray-200 bg-white' }}">
                    
                    <div class="flex justify-between items-center mb-3 border-b pb-2">
                        <p class="text-lg font-bold text-gray-800">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                        <p class="text-md font-bold text-blue-600">{{ $trip->scheduled_at->format('g:i A') }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500 uppercase tracking-wide text-xs">Pickup</p>
                        <a href="https://maps.google.com/?q={{ urlencode($trip->pickup_address) }}" class="text-blue-600 underline font-medium">{{ $trip->pickup_address }}</a>
                        
                        <p class="text-sm text-gray-500 uppercase tracking-wide text-xs mt-3">Dropoff</p>
                        <a href="https://maps.google.com/?q={{ urlencode($trip->dropoff_address) }}" class="text-blue-600 underline font-medium">{{ $trip->dropoff_address }}</a>
                    </div>

                    @if($trip->trip_notes)
                        <div class="bg-yellow-50 border border-yellow-200 p-2 rounded text-sm text-yellow-800 mb-4">
                            ⚠️ {{ $trip->trip_notes }}
                        </div>
                    @endif

                    <!-- Dynamic Status Button -->
                    @php
                        $nextAction = match($trip->status) {
                            'assigned' => ['status' => 'en_route', 'label' => 'Start Route (En Route)', 'color' => 'bg-purple-600'],
                            'en_route' => ['status' => 'arrived', 'label' => 'Mark Arrived', 'color' => 'bg-yellow-600'],
                            'arrived' => ['status' => 'in_transit', 'label' => 'Patient Onboard', 'color' => 'bg-orange-600'],
                            'in_transit' => ['status' => 'completed', 'label' => 'Complete Drop-off', 'color' => 'bg-green-600'],
                            default => null,
                        };
                    @endphp

                    @if($nextAction)
                        <form action="/driver/update/{{ $trip->id }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="status" value="{{ $nextAction['status'] }}">
                            
                            @if(in_array($nextAction['status'], ['in_transit', 'completed']))
                                <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <label class="block text-xs font-bold text-blue-800 uppercase mb-2">
                                        {{ $nextAction['status'] === 'in_transit' ? 'Starting Odometer (Required)' : 'Ending Odometer (Required)' }}
                                    </label>
                                    <input type="number" name="odometer" required
                                        class="w-full border-2 border-blue-300 rounded p-3 text-xl font-mono text-center focus:outline-none focus:border-blue-600" 
                                        placeholder="e.g. 45102">
                                </div>
                            @endif

                            <button type="submit" class="w-full {{ $nextAction['color'] }} text-white font-bold py-4 rounded-lg text-lg shadow-lg active:scale-95 transition-transform">
                                {{ $nextAction['label'] }}
                            </button>
                        </form>
                    @else
                        <div class="w-full bg-gray-200 text-gray-600 text-center font-bold py-3 rounded-lg text-lg mt-4">
                            Trip Completed
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>