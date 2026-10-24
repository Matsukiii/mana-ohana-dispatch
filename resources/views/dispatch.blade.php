<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mana Ohana - Dispatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 min-h-screen">
    <div class="max-w-[1600px] mx-auto">
        <!-- Top Action Bar -->
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Mana Ohana Dispatch Board</h1>
                <p class="text-sm text-gray-500 mt-1">Live NEMT Dispatch & Scheduling Overview</p>
            </div>
            
            <div class="flex flex-wrap gap-3 items-center">
                <!-- Date Selector Filter for Board -->
                <form method="GET" action="/dispatch" class="flex items-center gap-2 bg-white border p-1.5 rounded-lg shadow-sm">
                    <span class="text-xs font-semibold text-gray-500 uppercase pl-2">Date:</span>
                    <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()" class="text-sm font-semibold text-gray-800 outline-none cursor-pointer">
                </form>

                <button onclick="document.getElementById('addDriverModal').classList.remove('hidden')" 
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg text-sm shadow transition">
                    + Add Driver
                </button>

                <a href="/history" class="text-blue-600 font-semibold hover:underline px-2 text-sm">View History</a>

                <button onclick="document.getElementById('newPatientModal').classList.remove('hidden')" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition">
                    + New Patient
                </button>

                <button onclick="document.getElementById('newTripModal').classList.remove('hidden')" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition">
                    + New Trip
                </button>

                <form action="/logout" method="POST" class="ml-2 border-l pl-4 border-gray-300">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-600 text-sm font-semibold">Log Out</button>
                </form>
            </div>
        </div>

        <!-- Add Driver Modal -->
        <div id="addDriverModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Add New Driver</h3>
                    <button onclick="document.getElementById('addDriverModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <form action="{{ route('drivers.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Full Name</label>
                        <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Password</label>
                        <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('addDriverModal').classList.add('hidden')" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-sm bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700">Save Driver</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- New Trip Modal -->
        <div id="newTripModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Schedule New NEMT Trip</h3>
                    <button onclick="document.getElementById('newTripModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                
                <form action="/dispatch/trips" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Patient</label>
                        <select name="patient_id" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">Select patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }} {{ $patient->requires_wheelchair ? '(Wheelchair)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pickup Address</label>
                        <input type="text" name="pickup_address" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="123 Main St, Honolulu" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Dropoff Address</label>
                        <input type="text" name="dropoff_address" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Clinic / Hospital name & address" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Scheduled Time</label>
                        <input type="datetime-local" name="scheduled_at" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Assign Driver (Optional)</label>
                        <select name="driver_id" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">Leave Unassigned</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Special Notes</label>
                        <input type="text" name="trip_notes" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Wheelchair required, gate code, oxygen, etc.">
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" onclick="document.getElementById('newTripModal').classList.add('hidden')" 
                                class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm hover:bg-gray-300">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700 font-medium">Save & Schedule</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- New Patient Modal -->
        <div id="newPatientModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Add New Patient</h3>
                    <button onclick="document.getElementById('newPatientModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                
                <form action="/dispatch/patients" method="POST" class="space-y-3">
                    @csrf
                    <div class="flex gap-2">
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">First Name</label>
                            <input type="text" name="first_name" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Last Name</label>
                            <input type="text" name="last_name" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Phone Number</label>
                        <input type="text" name="phone" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="808-555-0000">
                    </div>

                    <div class="flex items-center gap-2 mt-4 mb-2 p-3 bg-gray-50 border rounded-lg">
                        <input type="checkbox" name="requires_wheelchair" id="wheelchair_check" value="1" class="w-5 h-5 text-indigo-600 rounded">
                        <label for="wheelchair_check" class="text-sm font-semibold text-gray-800">Requires Wheelchair Accessible Vehicle</label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Medical/Location Notes</label>
                        <input type="text" name="notes" class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Oxygen tank, gate code, etc.">
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" onclick="document.getElementById('newPatientModal').classList.add('hidden')" 
                                class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-sm hover:bg-gray-300">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700 font-medium">Save Patient</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Dispatch Board Columns Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 items-start">
            
            <!-- Unassigned Column -->
            <div class="bg-white rounded-xl shadow-md p-4 border-t-4 border-red-500">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Unassigned Trips</h2>
                    <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded-full">{{ count($unassignedTrips) }}</span>
                </div>

                @forelse($unassignedTrips as $trip)
                    <div class="border border-gray-200 rounded-lg p-4 mb-4 bg-red-50/30 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-1">
                            <p class="font-bold text-gray-900">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                            @if($trip->patient->requires_wheelchair)
                                <span class="bg-indigo-100 text-indigo-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">♿ Wheelchair</span>
                            @endif
                        </div>

                        <p class="text-xs text-gray-600 mt-1"><span class="font-semibold text-gray-700">From:</span> {{ $trip->pickup_address }}</p>
                        <p class="text-xs text-gray-600"><span class="font-semibold text-gray-700">To:</span> {{ $trip->dropoff_address }}</p>
                        <p class="text-xs font-bold text-blue-600 mt-2">Time: {{ $trip->scheduled_at->format('g:i A') }}</p>
                        
                        @if($trip->trip_notes)
                            <p class="text-xs italic text-gray-500 mt-1 bg-white p-1.5 rounded border border-gray-100">"{{ $trip->trip_notes }}"</p>
                        @endif

                        <div class="mt-3 flex gap-2 items-center pt-2 border-t border-gray-100">
                            <form action="/dispatch/assign/{{ $trip->id }}" method="POST" class="flex flex-1 gap-1">
                                @csrf
                                <select name="driver_id" class="border rounded-md p-1 flex-1 text-xs outline-none focus:ring-1 focus:ring-blue-500" required>
                                    <option value="">Assign Driver...</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-blue-600 text-white px-2.5 py-1 rounded-md text-xs font-medium hover:bg-blue-700 transition">Assign</button>
                            </form>
                            
                            <form action="/dispatch/cancel/{{ $trip->id }}" method="POST" onsubmit="return confirm('Cancel this trip?');">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold px-1.5 py-1" title="Cancel Trip">✕</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic text-center py-6">No unassigned trips right now.</p>
                @endforelse
            </div>

            <!-- Driver Columns -->
            @foreach($drivers as $driver)
                <div class="bg-white rounded-xl shadow-md p-4 border-t-4 border-blue-500">
                    <div class="flex justify-between items-center mb-4 pb-2 border-b border-gray-100">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">{{ $driver->name }}</h2>
                            <p class="text-[11px] text-gray-400">{{ count($driver->assignedTrips) }} Scheduled Trips</p>
                        </div>
                        <a href="/driver" target="_blank" class="text-xs text-blue-600 font-semibold hover:underline bg-blue-50 px-2 py-1 rounded">View Manifest</a>
                    </div>
                    
                    @forelse($driver->assignedTrips as $trip)
                        @php
                            $statusClasses = match($trip->status) {
                                'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'en_route', 'in_transit', 'arrived' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                default => 'bg-gray-100 text-gray-700 border-gray-200',
                            };
                        @endphp
                        
                        <div class="border border-gray-200 rounded-lg p-3 mb-3 text-xs {{ $trip->status === 'completed' ? 'bg-emerald-50/30' : 'bg-white' }} hover:shadow-sm transition">
                            <div class="flex justify-between items-start gap-1 mb-1">
                                <p class="font-bold text-gray-900 text-sm">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border uppercase tracking-wider {{ $statusClasses }}">
                                    {{ str_replace('_', ' ', $trip->status) }}
                                </span>
                            </div>
                            
                            <p class="text-gray-600 mt-1"><span class="font-semibold text-gray-700">From:</span> {{ $trip->pickup_address }}</p>
                            <p class="text-gray-600"><span class="font-semibold text-gray-700">To:</span> {{ $trip->dropoff_address }}</p>
                            <p class="font-bold text-blue-600 mt-1.5">Time: {{ $trip->scheduled_at->format('g:i A') }}</p>

                            <!-- Reassign Driver dropdown -->
                            @if($trip->status !== 'completed' && $trip->status !== 'cancelled')
                                <div class="mt-2 pt-2 border-t border-gray-100 flex justify-between items-center gap-2">
                                    <form action="/dispatch/assign/{{ $trip->id }}" method="POST" class="flex flex-1 items-center gap-1">
                                        @csrf
                                        <select name="driver_id" onchange="this.form.submit()" class="w-full border rounded p-1 text-[11px] text-gray-600 bg-gray-50 focus:bg-white outline-none">
                                            <option value="">Reassign driver...</option>
                                            @foreach($drivers as $d)
                                                @if($d->id !== $driver->id)
                                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </form>

                                    <form action="/dispatch/cancel/{{ $trip->id }}" method="POST" onsubmit="return confirm('Cancel trip?');">
                                        @csrf
                                        <button type="submit" class="text-gray-400 hover:text-red-600 text-xs font-bold" title="Cancel Trip">✕</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic text-center py-6">No trips assigned yet.</p>
                    @endforelse
                </div>
            @endforeach

        </div>
    </div>
    
    <!-- Intelligent Auto-Refresh (Pauses when any modal is open) -->
    <script>
        setInterval(() => {
            const addDriverModal = document.getElementById('addDriverModal');
            const newTripModal = document.getElementById('newTripModal');
            const newPatientModal = document.getElementById('newPatientModal');
            
            const isAnyModalOpen = 
                (addDriverModal && !addDriverModal.classList.contains('hidden')) ||
                (newTripModal && !newTripModal.classList.contains('hidden')) ||
                (newPatientModal && !newPatientModal.classList.contains('hidden'));

            if (!isAnyModalOpen) {
                window.location.reload();
            }   
        }, 15000);
    </script>
</body>
</html>