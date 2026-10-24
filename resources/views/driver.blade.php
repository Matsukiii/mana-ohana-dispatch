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
        
        <!-- Header Bar -->
        <div class="bg-blue-800 text-white p-4 shadow-md sticky top-0 flex justify-between items-center z-10">
            <div>
                <h1 class="text-xl font-bold">Driver Manifest</h1>
                <p class="text-sm opacity-80">{{ $user->name }}</p>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="bg-blue-900 text-xs px-3 py-1.5 rounded hover:bg-red-600 transition font-semibold">Logout</button>
            </form> 
        </div>

        <!-- Filter Navigation & Date Picker -->
        <div class="bg-gray-100 p-3 space-y-3 border-b">
            <!-- Filter Tabs -->
            <div class="flex gap-2 text-xs font-semibold overflow-x-auto pb-1">
                <a href="{{ route('driver.dashboard', ['filter' => 'today']) }}" 
                   class="px-3 py-2 rounded-md whitespace-nowrap shadow-sm {{ $filter === 'today' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }}">
                    Today's Scheduled
                </a>
                <a href="{{ route('driver.dashboard', ['filter' => 'in_progress']) }}" 
                   class="px-3 py-2 rounded-md whitespace-nowrap shadow-sm {{ $filter === 'in_progress' ? 'bg-amber-500 text-white' : 'bg-white text-gray-700' }}">
                    Active Running
                </a>
                <a href="{{ route('driver.dashboard', ['filter' => 'history']) }}" 
                   class="px-3 py-2 rounded-md whitespace-nowrap shadow-sm {{ $filter === 'history' ? 'bg-gray-700 text-white' : 'bg-white text-gray-700' }}">
                    Past History
                </a>
            </div>

            <!-- Date Picker -->
            <form method="GET" action="{{ route('driver.dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="date" name="date" value="{{ $selectedDate }}" 
                       onchange="this.form.submit()" 
                       class="bg-white border rounded-md px-3 py-1.5 text-xs text-gray-700 w-full focus:outline-none focus:ring-1 focus:ring-blue-500 font-medium">
            </form>
        </div>

        <!-- Trip Cards List -->
        <div class="p-4">
            @forelse($trips as $trip)
                @php
                    // Dynamic navigation target based on trip state
                    $isPatientOnboard = in_array($trip->status, ['in_transit']);
                    $activeAddress = $isPatientOnboard ? $trip->dropoff_address : $trip->pickup_address;
                    $navLabel = $isPatientOnboard ? 'Navigate to Dropoff' : 'Navigate to Pickup';
                    $navBg = $isPatientOnboard ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-blue-600 hover:bg-blue-700';

                    $nextAction = match($trip->status) {
                        'assigned' => ['status' => 'en_route', 'label' => '🚗 Start Route (En Route)', 'color' => 'bg-amber-500 hover:bg-amber-600'],
                        'en_route' => ['status' => 'arrived', 'label' => '📍 Mark Arrived at Pickup', 'color' => 'bg-blue-600 hover:bg-blue-700'],
                        'arrived' => ['status' => 'in_transit', 'label' => '👤 Patient On Board', 'color' => 'bg-purple-600 hover:bg-purple-700'],
                        'in_transit' => ['status' => 'completed', 'label' => '✅ Complete Drop-off', 'color' => 'bg-emerald-600 hover:bg-emerald-700'],
                        default => null,
                    };
                @endphp

                <div class="border-2 rounded-xl p-4 mb-4 shadow-sm relative overflow-hidden
                    {{ $trip->status === 'completed' ? 'border-emerald-300 bg-emerald-50/40' : 'border-gray-200 bg-white' }}">
                    
                    <!-- Patient & Scheduled Time -->
                    <div class="flex justify-between items-start mb-3 border-b pb-2">
                        <div>
                            <p class="text-lg font-bold text-gray-800">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @if($trip->patient->requires_wheelchair)
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">♿ Wheelchair</span>
                                @endif
                                @if($trip->patient->phone)
                                    <a href="tel:{{ $trip->patient->phone }}" class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-bold px-2 py-0.5 rounded border">
                                        📞 {{ $trip->patient->phone }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <p class="text-md font-bold text-blue-600">{{ $trip->scheduled_at->format('g:i A') }}</p>
                    </div>

                    <!-- Pickup & Dropoff Address Blocks -->
                    <div class="mb-4 space-y-2 text-sm">
                        <!-- Pickup -->
                        <div class="bg-gray-50 border border-gray-100 rounded-lg p-2.5">
                            <div class="flex justify-between items-center mb-0.5">
                                <span class="text-gray-400 uppercase tracking-wide text-[10px] font-bold">Pickup Location</span>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($trip->pickup_address) }}" target="_blank" class="text-blue-600 hover:underline text-[11px] font-semibold">
                                    Map &rarr;
                                </a>
                            </div>
                            <p class="font-semibold text-gray-800 text-xs">📍 {{ $trip->pickup_address }}</p>
                        </div>
                        
                        <!-- Dropoff -->
                        <div class="bg-gray-50 border border-gray-100 rounded-lg p-2.5">
                            <div class="flex justify-between items-center mb-0.5">
                                <span class="text-gray-400 uppercase tracking-wide text-[10px] font-bold">Dropoff Location</span>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($trip->dropoff_address) }}" target="_blank" class="text-blue-600 hover:underline text-[11px] font-semibold">
                                    Map &rarr;
                                </a>
                            </div>
                            <p class="font-semibold text-gray-800 text-xs">🏥 {{ $trip->dropoff_address }}</p>
                        </div>
                    </div>

                    <!-- Special Notes -->
                    @if($trip->trip_notes)
                        <div class="bg-amber-50 border border-amber-200 p-2.5 rounded-lg text-xs text-amber-800 mb-4">
                            ⚠️ <span class="font-semibold">Notes:</span> {{ $trip->trip_notes }}
                        </div>
                    @endif

                    <!-- Primary GPS Directions Button -->
                    @if($trip->status !== 'completed')
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($activeAddress) }}" 
                           target="_blank" 
                           class="w-full flex items-center justify-center gap-2 {{ $navBg }} text-white font-bold py-3 px-4 rounded-xl text-sm shadow transition mb-2">
                            🧭 {{ $navLabel }}
                        </a>
                    @endif

                    <!-- Dynamic Action Form Button -->
                    @if($nextAction)
                        <form action="/driver/update/{{ $trip->id }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $nextAction['status'] }}">
                            <button type="submit" class="w-full {{ $nextAction['color'] }} text-white font-bold py-3.5 rounded-xl text-base shadow-md active:scale-95 transition-transform">
                                {{ $nextAction['label'] }}
                            </button>
                        </form>
                    @else
                        <div class="w-full bg-gray-100 text-gray-500 border border-gray-200 text-center font-bold py-3 rounded-xl text-sm uppercase tracking-wider">
                            ✓ Trip Completed
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-12 text-gray-400">
                    <p class="text-lg font-semibold">No trips found</p>
                    <p class="text-xs mt-1">Check back later or change your date filter.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>