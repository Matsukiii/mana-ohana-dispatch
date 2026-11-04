<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mana Ohana - Transport Dispatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#fcf8f6] font-sans antialiased h-screen overflow-hidden flex flex-col relative">

    <!-- Main Content Background Artwork -->
    <div class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none opacity-80" style="background-image: url('{{ asset('images/background.png') }}');"></div>

    <!-- ================= TOP HEADER BAR ================= -->
    <header class="min-h-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 flex flex-col md:flex-row items-center justify-between px-4 md:px-8 py-3 md:py-0 z-30 shadow-sm gap-3">
        <!-- Top Left Logo Area -->
        <div class="flex items-center justify-between w-full md:w-72">
            <img src="{{ asset('images/logo.png') }}" alt="Mana Ohana Transportation" class="h-8 md:h-10 w-auto object-contain">
        </div>

        <!-- Top Right Actions -->
        <div class="flex flex-wrap items-center justify-center gap-2">
            <!-- Date Filter Form -->
            <form method="GET" action="/dispatch" class="flex items-center bg-white border border-slate-200/80 rounded-xl px-2.5 py-1.5 md:px-3 md:py-2 shadow-sm {{ ($scope ?? '') === 'all' ? 'opacity-50 pointer-events-none' : '' }}">
                <input type="hidden" name="scope" value="{{ $scope ?? 'today' }}">
                <svg class="w-4 h-4 text-orange-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-[10px] font-bold text-slate-400 uppercase mr-1">DATE</span>
                <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()"
                    {{ ($scope ?? '') === 'all' ? 'disabled' : '' }}
                    class="bg-transparent text-xs font-bold text-slate-800 outline-none cursor-pointer">
            </form>

            <!-- New Patient Button -->
            <button onclick="document.getElementById('newPatientModal').classList.remove('hidden')" class="bg-[#b81c1c] hover:bg-red-800 text-white font-semibold px-3 py-2 md:px-4 md:py-2.5 rounded-xl text-xs shadow-md transition">
                + Patient
            </button>

            <!-- New Trip Button -->
            <button onclick="document.getElementById('newTripModal').classList.remove('hidden')" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 text-white font-semibold px-3 py-2 md:px-4 md:py-2.5 rounded-xl text-xs shadow-md transition">
                + Trip
            </button>

            <!-- Log Out -->
            <form action="/logout" method="POST" class="border-l pl-2 md:pl-3 border-slate-300">
                @csrf
                <button type="submit" class="text-slate-600 hover:text-red-600 text-xs font-semibold transition">Logout</button>
            </form>
        </div>
    </header>

    <!-- MAIN BODY LAYOUT -->
    <div class="flex flex-col md:flex-row flex-1 overflow-hidden relative z-20">

        <!-- SIDEBAR -->
        <aside class="w-full md:w-72 bg-[#b81c1c] text-white flex flex-col justify-between shadow-2xl relative overflow-hidden bg-cover bg-center shrink-0" style="background-image: url('{{ asset('images/sidebar-bg.png') }}');">
            <div class="absolute inset-0 bg-red-950/40 pointer-events-none"></div>

            <nav class="flex md:flex-col p-3 md:mt-6 md:px-4 space-x-2 md:space-x-0 md:space-y-2 relative z-10 overflow-x-auto">
                <button onclick="switchTab('dispatch')" id="nav-dispatch" class="flex-1 md:w-full flex items-center justify-center md:justify-start space-x-2 md:space-x-3 px-3 md:px-4 py-2.5 md:py-3.5 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 text-white font-semibold shadow-md transition text-xs md:text-sm whitespace-nowrap">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dispatch Board</span>
                </button>

                <button onclick="switchTab('drivers')" id="nav-drivers" class="flex-1 md:w-full flex items-center justify-center md:justify-start space-x-2 md:space-x-3 px-3 md:px-4 py-2.5 md:py-3.5 rounded-xl text-red-100 hover:bg-white/10 font-medium transition text-xs md:text-sm whitespace-nowrap">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Drivers</span>
                </button>

                <button onclick="switchTab('reports')" id="nav-reports" class="flex-1 md:w-full flex items-center justify-center md:justify-start space-x-2 md:space-x-3 px-3 md:px-4 py-2.5 md:py-3.5 rounded-xl text-red-100 hover:bg-white/10 font-medium transition text-xs md:text-sm whitespace-nowrap">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    </svg>
                    <span>Reports & History</span>
                </button>
            </nav>

            <div class="hidden md:block p-6 relative z-10 text-[11px] text-red-200/80 font-medium">
                Mana Ohana Dispatch
            </div>
        </aside>

        <!-- RIGHT CONTENT VIEW PANEL -->
        <div class="flex-1 flex flex-col overflow-y-auto p-8">

            <!-- Page Title Area -->
            <div id="header-title" class="mb-6">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Mana Ohana Dispatch Board</h1>
                <p class="text-sm text-slate-500 mt-0.5">Live NEMT Dispatch & Scheduling Overview</p>
            </div>

            <!-- TAB 1: DISPATCH BOARD (Enlarged Cards & Text) -->
            <div id="tab-dispatch" class="tab-content grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 items-start">

                <!-- Unassigned Trips Card -->
                <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 border border-white/60">
                    <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-xl p-4 text-white shadow-md mb-5">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <h3 class="text-base font-bold tracking-wider">Unassigned Trips</h3>
                                <p class="text-xs text-orange-100 mt-0.5">Pending queue</p>
                            </div>
                            <span class="bg-white text-orange-600 font-extrabold text-sm px-3 py-1 rounded-full shadow">{{ count($unassignedTrips) }}</span>
                        </div>

                        <!-- Scope Filter Buttons -->
                        <div class="flex items-center gap-1.5 pt-2 border-t border-white/20">
                            <a href="/dispatch?scope=today&date={{ $selectedDate }}"
                                class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ ($scope ?? 'today') === 'today' ? 'bg-white text-orange-600 shadow-sm' : 'bg-orange-600/40 text-white hover:bg-orange-600/60' }}">
                                Today
                            </a>
                            <a href="/dispatch?scope=all&date={{ $selectedDate }}"
                                class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ ($scope ?? '') === 'all' ? 'bg-white text-orange-600 shadow-sm' : 'bg-orange-600/40 text-white hover:bg-orange-600/60' }}">
                                All Pending
                            </a>
                        </div>
                    </div>

                    @forelse($unassignedTrips as $trip)
                    @php
                    $isToday = $trip->scheduled_at->isToday();
                    $isImminent = $isToday && $trip->scheduled_at->isFuture() && $trip->scheduled_at->diffInMinutes(now()) <= 45;
                        $isPastDue=$trip->scheduled_at->isPast();
                        @endphp

                        <div class="border rounded-xl p-4 mb-3.5 shadow-sm space-y-1.5 transition-all {{ $isPastDue ? 'border-red-500 bg-red-50/60 shadow-md ring-2 ring-red-400/30' : ($isImminent ? 'border-amber-500 bg-amber-50/75 shadow-md ring-2 ring-amber-400/30 animate-pulse' : 'border-slate-200 bg-white') }}">
                            <div class="flex justify-between items-start">
                                <p class="font-bold text-slate-900 text-sm">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>

                                <div class="flex items-center gap-1.5">
                                    @if($isPastDue)
                                    <span class="bg-red-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider">
                                        ⚠️
                                    </span>
                                    @elseif($isImminent)
                                    <span class="bg-amber-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider animate-pulse">
                                        ⏰
                                    </span>
                                    @endif

                                    @if($trip->patient->requires_wheelchair)
                                    <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">♿ Wheelchair</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-xs text-slate-600"><span class="font-semibold text-slate-700">From:</span> {{ $trip->pickup_address }}</p>
                            <p class="text-xs text-slate-600"><span class="font-semibold text-slate-700">To:</span> {{ $trip->dropoff_address }}</p>
                            <p class="text-xs font-bold {{ $isImminent || $isPastDue ? 'text-red-600' : 'text-orange-600' }} pt-1">
                                @if(($scope ?? 'today') === 'all')
                                {{ $trip->scheduled_at->format('M d, Y - g:i A') }}
                                @else
                                Time: {{ $trip->scheduled_at->format('g:i A') }}
                                <span class="text-[10px] font-normal text-slate-500">({{ $trip->scheduled_at->diffForHumans() }})</span>
                                @endif
                            </p>

                            <!-- Updated Form Layout -->
                            <form action="/dispatch/assign/{{ $trip->id }}" method="POST" class="mt-3 pt-2 border-t border-slate-100 flex flex-col gap-2">
                                @csrf
                                <select name="driver_id" class="w-full border border-slate-200 rounded-lg p-2 text-xs outline-none bg-slate-50 font-medium focus:ring-1 focus:ring-orange-500" required>
                                    <option value="">Assign Driver...</option>
                                    @foreach($activeDrivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                    @endforeach
                                </select>
                                <div class="flex gap-2">
                                    <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2 px-3 rounded-lg text-xs font-bold transition shadow-sm">
                                        Assign
                                    </button>
                                </div>
                            </form>

                            <!-- Cancel Button Form -->
                            <form action="/dispatch/cancel/{{ $trip->id }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this trip?');" class="mt-1">
                                @csrf
                                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 py-1.5 px-3 rounded-lg text-xs font-semibold transition border border-red-200">
                                    Cancel Trip
                                </button>
                            </form>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-sm text-slate-400 italic">No unassigned trips right now.</p>
                        </div>
                        @endforelse
                </div>
                <!-- Driver Columns -->
                @foreach($activeDrivers as $driver)
                <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 border border-white/60">
                    <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">{{ $driver->name }}</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-0.5">{{ count($driver->assignedTrips) }} Scheduled Trips</p>
                        </div>
                        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-2.5 py-1 rounded-lg">Active</span>
                    </div>

                    @forelse($driver->assignedTrips as $trip)
                    @php
                    $isToday = $trip->scheduled_at->isToday();
                    $isFuture = $trip->scheduled_at->isFuture();
                    $isPastDue = $trip->scheduled_at->isPast() && !in_array($trip->status, ['completed', 'cancelled']);
                    $isImminent = $isToday && $isFuture && $trip->scheduled_at->diffInMinutes(now()) <= 45;
                        @endphp

                        <div class="border rounded-xl p-4 mb-3.5 text-xs shadow-sm space-y-1.5 transition-all 
                            {{ $isPastDue ? 'border-red-500 bg-red-50/60 shadow-md ring-2 ring-red-400/30' : ($isImminent ? 'border-amber-500 bg-amber-50/75 shadow-md ring-2 ring-amber-400/30 animate-pulse' : 'border-slate-200/80 bg-white') }}">
                        <div class="flex justify-between items-start">
                            <p class="font-bold text-slate-900 text-sm">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                            <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full border uppercase bg-slate-100 text-slate-700">
                                {{ str_replace('_', ' ', $trip->status) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600"><span class="font-semibold text-slate-700">From:</span> {{ $trip->pickup_address }}</p>
                        <p class="text-xs text-slate-600"><span class="font-semibold text-slate-700">To:</span> {{ $trip->dropoff_address }}</p>
                        <p class="text-xs font-bold {{ $isPastDue ? 'text-red-600' : 'text-blue-600' }} pt-1">
                            @if(($scope ?? 'today') === 'all')
                            {{ $trip->scheduled_at->format('M d, Y - g:i A') }}
                            @else
                            Time: {{ $trip->scheduled_at->format('g:i A') }}
                            @endif
                        </p>

                        <!-- Reassign Driver Form -->
                        <form action="/dispatch/assign/{{ $trip->id }}" method="POST" class="mt-3 pt-2 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                            @csrf
                            <select name="driver_id" class="w-full border border-slate-200 rounded-lg p-2 text-xs outline-none bg-slate-50 font-medium focus:ring-1 focus:ring-orange-500" required>
                                <option value="">Reassign to...</option>
                                @foreach($activeDrivers as $activeDriverOption)
                                <option value="{{ $activeDriverOption->id }}" {{ $activeDriverOption->id == $trip->driver_id ? 'selected' : '' }}>
                                    {{ $activeDriverOption->name }}
                                </option>
                                @endforeach
                            </select>
                            <button type="submit" class="w-full sm:w-auto bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-lg text-xs font-bold transition shadow-sm whitespace-nowrap">
                                Reassign
                            </button>
                        </form>

                        <!-- Unassign Trip Form -->
                        <form action="{{ route('trips.unassign', $trip->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to unassign this trip?');" class="mt-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 py-1.5 px-3 rounded-lg text-xs font-semibold transition border border-slate-200">
                                ✕ Unassign Trip
                            </button>
                        </form>
                </div><!-- Closing the individual trip card div -->
                @empty
                <div class="text-center py-8">
                    <p class="text-sm text-slate-400 italic">No trips assigned yet.</p>
                </div>
                @endforelse
            </div>
            @endforeach
            </div>
            <!-- TAB 2: DRIVERS MANAGEMENT WITH ACTIVE/INACTIVE FILTER BUTTONS -->
            <div id="tab-drivers" class="tab-content hidden max-w-5xl mx-auto w-full bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 border border-white">
                <div class="flex flex-wrap justify-between items-center mb-6 pb-4 border-b border-slate-100 gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Drivers & Fleet Account Control</h3>
                        <p class="text-xs text-slate-500">Manage active driver accounts or reactivate disabled credentials.</p>
                    </div>

                    <div class="flex items-center space-x-3">
                        <!-- Active / Inactive Filter Buttons -->
                        <div class="bg-slate-100 p-1 rounded-xl flex space-x-1 border border-slate-200">
                            <button type="button" onclick="filterDriverList('active')" id="filter-btn-active" class="px-3 py-1.5 rounded-lg text-xs font-bold transition bg-white text-slate-800 shadow-sm">
                                Active Drivers
                            </button>
                            <button type="button" onclick="filterDriverList('inactive')" id="filter-btn-inactive" class="px-3 py-1.5 rounded-lg text-xs font-bold transition text-slate-500 hover:text-slate-800">
                                Disabled Drivers
                            </button>
                        </div>

                        <!-- Add Driver Button -->
                        <button onclick="document.getElementById('addDriverModal').classList.remove('hidden')" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow transition">
                            + Add New Driver
                        </button>
                    </div>
                </div>

                <!-- Drivers Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                                <th class="p-3.5 rounded-l-xl">Driver Name</th>
                                <th class="p-3.5">Email Address</th>
                                <th class="p-3.5">Phone Number</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 rounded-r-xl text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @foreach($allDrivers as $driver)
                            <tr class="driver-row hover:bg-slate-50 transition" data-status="{{ $driver->is_active ? 'active' : 'inactive' }}">
                                <td class="p-3.5 font-semibold text-slate-900">{{ $driver->name }}</td>
                                <td class="p-3.5 text-slate-500">{{ $driver->email }}</td>
                                <td class="p-3.5 text-slate-600 font-medium">{{ $driver->phone ?? 'N/A' }}</td>
                                <td class="p-3.5">
                                    <span class="px-3 py-1 text-xs font-bold rounded-full {{ $driver->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $driver->is_active ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-right">
                                    <form action="{{ route('drivers.toggle-status', $driver->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold px-3.5 py-1.5 rounded-lg border shadow-sm {{ $driver->is_active ? 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' }}">
                                            {{ $driver->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: REPORTS & HISTORY -->
            <div id="tab-reports" class="tab-content hidden max-w-7xl mx-auto w-full bg-white/95 backdrop-blur-md rounded-2xl shadow-xl p-6 border border-white">
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Completed & Cancelled Trip Reports</h3>
                        <p class="text-xs text-slate-500">Historical audit log for completed and cancelled NEMT trips.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                                <th class="p-3.5 rounded-l-xl">Scheduled Time</th>
                                <th class="p-3.5">Patient</th>
                                <th class="p-3.5">Driver</th>
                                <th class="p-3.5">Route Details</th>
                                <th class="p-3.5">Logged Timestamps</th>
                                <th class="p-3.5 rounded-r-xl">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @php
                            $historyTrips = \App\Models\Trip::with(['patient', 'driver'])->whereIn('status', ['completed', 'cancelled', 'canceled'])->orderByDesc('scheduled_at')->get();
                            @endphp
                            @forelse($historyTrips as $htrip)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- Date & Scheduled Time -->
                                <td class="p-3.5 font-semibold text-slate-900">
                                    {{ $htrip->scheduled_at->format('M d, Y') }}<br>
                                    <span class="text-xs font-bold text-orange-600">{{ $htrip->scheduled_at->format('g:i A') }}</span>
                                </td>

                                <!-- Patient Details -->
                                <td class="p-3.5">
                                    <p class="font-bold text-slate-900">{{ $htrip->patient->first_name ?? 'N/A' }} {{ $htrip->patient->last_name ?? '' }}</p>
                                    <p class="text-xs text-slate-500">{{ $htrip->patient->phone ?? 'No phone' }}</p>
                                    @if(optional($htrip->patient)->requires_wheelchair)
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-[10px] font-bold px-1.5 py-0.5 rounded uppercase mt-1">♿ Wheelchair</span>
                                    @endif
                                </td>

                                <!-- Driver -->
                                <td class="p-3.5 font-medium text-slate-800">
                                    {{ $htrip->driver ? $htrip->driver->name : 'Unassigned' }}
                                </td>

                                <!-- Route Details -->
                                <td class="p-3.5 text-xs max-w-xs">
                                    <p><span class="font-semibold text-slate-600">From:</span> {{ $htrip->pickup_address }}</p>
                                    <p><span class="font-semibold text-slate-600">To:</span> {{ $htrip->dropoff_address }}</p>
                                    @if($htrip->trip_notes)
                                    <p class="italic text-slate-400 mt-1 bg-slate-50 p-1 rounded">"{{ $htrip->trip_notes }}"</p>
                                    @endif
                                </td>

                                <!-- Detailed Audit Timestamps -->
                                <td class="p-3.5 text-xs space-y-1">
                                    @if($htrip->en_route_at)
                                    <p class="text-slate-600"><span class="font-semibold text-slate-500">En Route:</span> {{ \Carbon\Carbon::parse($htrip->en_route_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if($htrip->arrived_at)
                                    <p class="text-slate-600"><span class="font-semibold text-slate-500">Arrived:</span> {{ \Carbon\Carbon::parse($htrip->arrived_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if($htrip->actual_pickup_at || $htrip->pickup_at)
                                    <p class="text-slate-600"><span class="font-semibold text-slate-500">Picked Up:</span> {{ \Carbon\Carbon::parse($htrip->actual_pickup_at ?? $htrip->pickup_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if($htrip->actual_dropoff_at || $htrip->dropoff_at)
                                    <p class="text-slate-600"><span class="font-semibold text-slate-500">Dropped Off:</span> {{ \Carbon\Carbon::parse($htrip->actual_dropoff_at ?? $htrip->dropoff_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if($htrip->completed_at)
                                    <p class="text-slate-600"><span class="font-semibold text-slate-500">Completed:</span> {{ \Carbon\Carbon::parse($htrip->completed_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if($htrip->cancelled_at)
                                    <p class="text-red-500 font-semibold"><span class="font-semibold text-slate-500">Cancelled:</span> {{ \Carbon\Carbon::parse($htrip->cancelled_at)->format('g:i:s A') }}</p>
                                    @endif
                                    @if(!$htrip->en_route_at && !$htrip->arrived_at && !$htrip->actual_pickup_at && !$htrip->pickup_at && !$htrip->completed_at && !$htrip->cancelled_at)
                                    <span class="text-slate-400 italic">No timestamps logged</span>
                                    @endif
                                </td>

                                <!-- Status Badge -->
                                <td class="p-3.5">
                                    @if(in_array($htrip->status, ['canceled', 'cancelled']))
                                    <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Cancelled</span>
                                    @else
                                    <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Completed</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-xs text-slate-400 italic">No past trip history available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- ================= MODALS ================= -->

    <!-- Add Driver Modal -->
    <div id="addDriverModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                <h3 class="text-lg font-bold text-slate-800">Add New Driver Account</h3>
                <button onclick="document.getElementById('addDriverModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form action="{{ route('drivers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Email Address</label>
                    <input type="email" name="email" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="808-555-0000" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Password</label>
                    <input type="password" name="password" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-500">
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('addDriverModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-600">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-orange-500 text-white font-semibold rounded-lg shadow">Save Driver</button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Trip Modal -->
    <div id="newTripModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                <h3 class="text-lg font-bold text-slate-800">Schedule New NEMT Trip</h3>
                <button onclick="document.getElementById('newTripModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form action="/dispatch/trips" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Patient</label>
                    <select name="patient_id" class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none bg-slate-50" required>
                        <option value="">Select patient...</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Pickup Address</label>
                    <input type="text" name="pickup_address" class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Dropoff Address</label>
                    <input type="text" name="dropoff_address" class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Scheduled Time</label>
                    <input type="datetime-local" name="scheduled_at" class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Trip Notes (Optional)</label>
                    <textarea name="trip_notes" rows="2" placeholder="e.g., Patient uses a folding wheelchair, needs assistance at door..." class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none resize-none focus:ring-1 focus:ring-orange-500"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Assign Driver (Optional)</label>
                    <select name="driver_id" class="w-full border border-slate-200 rounded-lg p-2 text-sm outline-none bg-slate-50">
                        <option value="">Leave Unassigned</option>
                        @foreach($activeDrivers as $driver)
                        <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('newTripModal').classList.add('hidden')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-orange-500 text-white text-sm font-semibold shadow">Save & Schedule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Patient Modal -->
    <div id="newPatientModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                <h3 class="text-lg font-bold text-slate-800">Add New Patient</h3>
                <button onclick="document.getElementById('newPatientModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form action="/dispatch/patients" method="POST" class="space-y-3">
                @csrf
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">First Name</label>
                        <input type="text" name="first_name" class="w-full border rounded-lg p-2 text-sm outline-none" required>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Last Name</label>
                        <input type="text" name="last_name" class="w-full border rounded-lg p-2 text-sm outline-none" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Phone Number</label>
                    <input type="text" name="phone" class="w-full border rounded-lg p-2 text-sm outline-none" placeholder="808-555-0000">
                </div>
                <div class="flex items-center gap-2 mt-3 mb-2 p-3 bg-slate-50 border rounded-xl">
                    <input type="checkbox" name="requires_wheelchair" id="wheelchair_check" value="1" class="w-5 h-5 text-orange-600 rounded">
                    <label for="wheelchair_check" class="text-sm font-bold text-slate-800">Requires Wheelchair Accessible Vehicle</label>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('newPatientModal').classList.add('hidden')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-orange-500 text-white text-sm font-semibold shadow">Save Patient</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Dynamic Tab Switching & Driver Filtering Script -->
    <script>
        function switchTab(tab) {
            const dispatchTab = document.getElementById('tab-dispatch');
            const driversTab = document.getElementById('tab-drivers');
            const reportsTab = document.getElementById('tab-reports');

            const navDispatch = document.getElementById('nav-dispatch');
            const navDrivers = document.getElementById('nav-drivers');
            const navReports = document.getElementById('nav-reports');
            const headerTitle = document.getElementById('header-title');

            // Hide all tabs
            dispatchTab.classList.add('hidden');
            driversTab.classList.add('hidden');
            reportsTab.classList.add('hidden');

            // Reset nav styles
            const inactiveClass = "w-full flex items-center space-x-3 px-4 py-3.5 rounded-xl text-red-100 hover:bg-white/10 font-medium transition text-sm";
            const activeClass = "w-full flex items-center space-x-3 px-4 py-3.5 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 text-white font-semibold shadow-md transition text-sm";

            navDispatch.className = inactiveClass;
            navDrivers.className = inactiveClass;
            navReports.className = inactiveClass;

            if (tab === 'dispatch') {
                dispatchTab.classList.remove('hidden');
                navDispatch.className = activeClass;
                headerTitle.innerHTML = `<h1 class="text-3xl font-bold text-slate-900 tracking-tight">Mana Ohana Dispatch Board</h1><p class="text-sm text-slate-500 mt-0.5">Live NEMT Dispatch & Scheduling Overview</p>`;
            } else if (tab === 'drivers') {
                driversTab.classList.remove('hidden');
                navDrivers.className = activeClass;
                headerTitle.innerHTML = `<h1 class="text-3xl font-bold text-slate-900 tracking-tight">Drivers Fleet Management</h1><p class="text-sm text-slate-500 mt-0.5">Active Driver Accounts & Status Controls</p>`;
            } else if (tab === 'reports') {
                reportsTab.classList.remove('hidden');
                navReports.className = activeClass;
                headerTitle.innerHTML = `<h1 class="text-3xl font-bold text-slate-900 tracking-tight">Reports & History</h1><p class="text-sm text-slate-500 mt-0.5">Historical Archive of Completed & Cancelled Trips</p>`;
            }
        }

        function filterDriverList(status) {
            const rows = document.querySelectorAll('.driver-row');
            const btnActive = document.getElementById('filter-btn-active');
            const btnInactive = document.getElementById('filter-btn-inactive');

            rows.forEach(row => {
                if (row.dataset.status === status) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });

            if (status === 'active') {
                btnActive.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition bg-white text-slate-800 shadow-sm";
                btnInactive.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition text-slate-500 hover:text-slate-800";
            } else {
                btnInactive.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition bg-white text-slate-800 shadow-sm";
                btnActive.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition text-slate-500 hover:text-slate-800";
            }
        }

        // Default filter view to active drivers on page load
        document.addEventListener('DOMContentLoaded', () => {
            filterDriverList('active');
        });
    </script>
</body>

</html>