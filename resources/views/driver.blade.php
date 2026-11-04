<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver App - {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fcf8f6] font-sans antialiased min-h-screen relative">

    <!-- Background Artwork -->
    <div class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none opacity-80 fixed" style="background-image: url('{{ asset('images/background.png') }}');"></div>

    <!-- Mobile Container Wrapper -->
    <div class="max-w-md mx-auto bg-white/95 backdrop-blur-md min-h-screen shadow-2xl border-x border-white/60 relative z-10 flex flex-col">
        
        <!-- Header Bar -->
        <div class="bg-gradient-to-r from-[#b81c1c] via-orange-600 to-amber-500 text-white p-4 shadow-md sticky top-0 flex justify-between items-center z-30">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="Mana Ohana Transportation" class="h-8 w-auto object-contain bg-white/10 p-1 rounded-lg">
                <div>
                    <h1 class="text-sm font-extrabold uppercase tracking-wider">Driver Manifest</h1>
                    <p class="text-xs text-orange-100 font-semibold">{{ $user->name }}</p>
                </div>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="bg-white/20 hover:bg-white/30 text-white text-xs px-3.5 py-1.5 rounded-xl transition font-bold border border-white/30 shadow-inner">Logout</button>
            </form> 
        </div>

        <!-- Filter Navigation & Date Picker -->
        <div class="bg-slate-50/90 backdrop-blur-md p-3.5 space-y-3 border-b border-slate-200/80">
            <!-- Filter Tabs -->
            <div class="flex gap-2 text-xs font-bold overflow-x-auto pb-1">
                <a href="{{ route('driver.dashboard', ['filter' => 'today']) }}" 
                   class="px-3.5 py-2 rounded-xl whitespace-nowrap shadow-sm transition {{ $filter === 'today' ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200' }}">
                    Today's Scheduled
                </a>
                <a href="{{ route('driver.dashboard', ['filter' => 'in_progress']) }}" 
                   class="px-3.5 py-2 rounded-xl whitespace-nowrap shadow-sm transition {{ $filter === 'in_progress' ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200' }}">
                    Active Running
                </a>
                <a href="{{ route('driver.dashboard', ['filter' => 'history']) }}" 
                   class="px-3.5 py-2 rounded-xl whitespace-nowrap shadow-sm transition {{ $filter === 'history' ? 'bg-slate-800 text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200' }}">
                    Past History
                </a>
            </div>

            <!-- Date Picker -->
            <form method="GET" action="{{ route('driver.dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="relative w-full">
                    <input type="date" name="date" value="{{ $selectedDate }}" 
                           onchange="this.form.submit()" 
                           class="bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-700 w-full focus:outline-none focus:ring-2 focus:ring-orange-500 font-bold shadow-sm cursor-pointer">
                </div>
            </form>
        </div>

        <!-- Trip Cards List -->
        <div class="p-4 flex-1 space-y-4">
            @forelse($trips as $trip)
                @php
                    // Dynamic navigation target based on trip state
                    $isPatientOnboard = in_array($trip->status, ['in_transit']);
                    $activeAddress = $isPatientOnboard ? $trip->dropoff_address : $trip->pickup_address;
                    $navLabel = $isPatientOnboard ? 'Navigate to Dropoff' : 'Navigate to Pickup';
                    $navBg = $isPatientOnboard ? 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700' : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700';

                    $nextAction = match($trip->status) {
                        'assigned' => ['status' => 'en_route', 'label' => '🚗 Start Route (En Route)', 'color' => 'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600'],
                        'en_route' => ['status' => 'arrived', 'label' => '📍 Mark Arrived at Pickup', 'color' => 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700'],
                        'arrived' => ['status' => 'in_transit', 'label' => '👤 Patient On Board', 'color' => 'bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700'],
                        'in_transit' => ['status' => 'completed', 'label' => '✅ Complete Drop-off', 'color' => 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700'],
                        default => null,
                    };
                @endphp

                <div class="border rounded-2xl p-4 shadow-md relative overflow-hidden transition hover:shadow-lg
                    {{ $trip->status === 'completed' ? 'border-emerald-300 bg-emerald-50/50' : 'border-slate-200 bg-white' }}">
                    
                    <!-- Patient & Scheduled Time -->
                    <div class="flex justify-between items-start mb-3 border-b border-slate-100 pb-3">
                        <div>
                            <p class="text-base font-extrabold text-slate-900">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                            @if($filter === 'today' && $trip->status !== 'completed')
                                <span class="text-[10px] font-semibold text-slate-500">
                                    ({{ $trip->scheduled_at->diffForHumans() }})
                                </span>
                            @endif
                            <div class="flex flex-wrap gap-1.5 mt-1.5">
                                @if($trip->patient->requires_wheelchair)
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase">♿ Wheelchair</span>
                                @endif
                                @if($trip->patient->phone)
                                    <a href="tel:{{ $trip->patient->phone }}" class="inline-block bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-slate-200">
                                        📞 {{ $trip->patient->phone }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="bg-orange-50 text-orange-600 border border-orange-200 px-3 py-1 rounded-xl text-xs font-extrabold shadow-sm text-right">
                            @if($filter === 'history' || $selectedDate !== now()->toDateString())
                                <span class="block text-[10px] text-slate-500 uppercase font-bold">{{ $trip->scheduled_at->format('M d') }}</span>
                            @endif
                            {{ $trip->scheduled_at->format('g:i A') }}
                        </div>
                    </div>

                    <!-- Pickup & Dropoff Address Blocks -->
                    <div class="mb-4 space-y-2.5 text-xs">
                        <!-- Pickup -->
                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-slate-400 uppercase tracking-wide text-[10px] font-bold">Pickup Location</span>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($trip->pickup_address) }}" target="_blank" class="text-orange-600 hover:underline text-[11px] font-bold">
                                    Map &rarr;
                                </a>
                            </div>
                            <p class="font-bold text-slate-800">📍 {{ $trip->pickup_address }}</p>
                        </div>
                        
                        <!-- Dropoff -->
                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-slate-400 uppercase tracking-wide text-[10px] font-bold">Dropoff Location</span>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($trip->dropoff_address) }}" target="_blank" class="text-orange-600 hover:underline text-[11px] font-bold">
                                    Map &rarr;
                                </a>
                            </div>
                            <p class="font-bold text-slate-800">🏥 {{ $trip->dropoff_address }}</p>
                        </div>
                    </div>

                    <!-- Special Notes -->
                    @if($trip->trip_notes)
                        <div class="bg-amber-50 border border-amber-200 p-3 rounded-xl text-xs text-amber-800 mb-4 font-medium">
                            ⚠️ <span class="font-bold">Notes:</span> {{ $trip->trip_notes }}
                        </div>
                    @endif

                    <!-- Primary GPS Directions Button -->
                    @if($trip->status !== 'completed')
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($activeAddress) }}" 
                           target="_blank" 
                           class="w-full flex items-center justify-center gap-2 {{ $navBg }} text-white font-bold py-3 px-4 rounded-xl text-xs shadow-md transition mb-2">
                            🧭 {{ $navLabel }}
                        </a>
                    @endif

                    <!-- Dynamic Action Form Button -->
                    @if($nextAction)
                        <form action="/driver/update/{{ $trip->id }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $nextAction['status'] }}">
                            <button type="submit" class="w-full {{ $nextAction['color'] }} text-white font-bold py-3.5 rounded-xl text-sm shadow-lg active:scale-95 transition-transform">
                                {{ $nextAction['label'] }}
                            </button>
                        </form>
                    @else
                        <div class="w-full bg-emerald-100 text-emerald-800 border border-emerald-200 text-center font-bold py-3 rounded-xl text-xs uppercase tracking-wider">
                            ✓ Trip Completed
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-16 text-slate-400 bg-white/50 rounded-2xl p-6 border border-dashed border-slate-200">
                    <p class="text-base font-bold text-slate-700">No trips found</p>
                    <p class="text-xs mt-1 text-slate-500">Check back later or change your date filter.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>