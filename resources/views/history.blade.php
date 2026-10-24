<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mana Ohana - Billing & Trip History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header & Action Bar -->
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Billing & Trip History</h1>
                <p class="text-xs text-gray-500 mt-1">Audit log for completed and cancelled NEMT trips</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Date Filter Form -->
                <form method="GET" action="/history" class="flex items-center gap-2 bg-white p-2 border rounded-lg shadow-sm">
                    <label class="text-xs font-semibold text-gray-600 uppercase">Filter Date:</label>
                    <input type="date" name="date" value="{{ $selectedDate ?? '' }}" onchange="this.form.submit()" class="text-sm font-medium border rounded px-2 py-1 outline-none text-gray-800 cursor-pointer">
                    @if(!empty($selectedDate))
                        <a href="/history" class="text-xs text-red-500 font-semibold hover:underline px-1">Clear</a>
                    @endif
                </form>

                <a href="/dispatch" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow transition">
                    &larr; Back to Dispatch
                </a>
            </div>
        </div>

        <!-- History Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200">
            <table class="min-w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white text-xs uppercase tracking-wider">
                        <th class="p-4">Date & Scheduled Time</th>
                        <th class="p-4">Patient</th>
                        <th class="p-4">Driver</th>
                        <th class="p-4">Route Details</th>
                        <th class="p-4">Logged Timestamps</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm divide-y divide-gray-100">
                    @forelse($completedTrips as $trip)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Date & Time -->
                            <td class="p-4 font-semibold text-gray-900">
                                {{ $trip->scheduled_at->format('M d, Y') }}<br>
                                <span class="text-xs font-bold text-blue-600">{{ $trip->scheduled_at->format('g:i A') }}</span>
                            </td>

                            <!-- Patient Details -->
                            <td class="p-4">
                                <p class="font-bold text-gray-900">{{ $trip->patient->first_name }} {{ $trip->patient->last_name }}</p>
                                <p class="text-xs text-gray-500">{{ $trip->patient->phone ?? 'No phone' }}</p>
                                @if($trip->patient->requires_wheelchair)
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-[10px] font-bold px-1.5 py-0.5 rounded uppercase mt-1">♿ Wheelchair</span>
                                @endif
                            </td>

                            <!-- Driver -->
                            <td class="p-4 font-medium text-gray-800">
                                {{ $trip->driver ? $trip->driver->name : 'Unassigned' }}
                            </td>

                            <!-- Route Details -->
                            <td class="p-4 text-xs max-w-xs">
                                <p><span class="font-semibold text-gray-600">From:</span> {{ $trip->pickup_address }}</p>
                                <p><span class="font-semibold text-gray-600">To:</span> {{ $trip->dropoff_address }}</p>
                                @if($trip->trip_notes)
                                    <p class="italic text-gray-400 mt-1 bg-gray-50 p-1 rounded">"{{ $trip->trip_notes }}"</p>
                                @endif
                            </td>

                            <!-- Detailed Audit Timestamps -->
                            <td class="p-4 text-xs space-y-1">
                                @if($trip->en_route_at)
                                    <p class="text-gray-600"><span class="font-semibold text-gray-500">En Route:</span> {{ $trip->en_route_at->format('g:i:s A') }}</p>
                                @endif
                                @if($trip->arrived_at)
                                    <p class="text-gray-600"><span class="font-semibold text-gray-500">Arrived:</span> {{ $trip->arrived_at->format('g:i:s A') }}</p>
                                @endif
                                @if($trip->actual_pickup_at || $trip->pickup_at)
                                    <p class="text-gray-600"><span class="font-semibold text-gray-500">Picked Up:</span> {{ ($trip->actual_pickup_at ?? $trip->pickup_at)->format('g:i:s A') }}</p>
                                @endif
                                @if($trip->actual_dropoff_at || $trip->dropoff_at)
                                    <p class="text-gray-600"><span class="font-semibold text-gray-500">Dropped Off:</span> {{ ($trip->actual_dropoff_at ?? $trip->dropoff_at)->format('g:i:s A') }}</p>
                                @endif
                                @if($trip->completed_at)
                                    <p class="text-gray-600"><span class="font-semibold text-gray-500">Completed:</span> {{ $trip->completed_at->format('g:i:s A') }}</p>
                                @endif
                                @if($trip->cancelled_at)
                                    <p class="text-red-500 font-semibold"><span class="font-semibold text-gray-500">Cancelled:</span> {{ $trip->cancelled_at->format('g:i:s A') }}</p>
                                @endif
                                @if(!$trip->en_route_at && !$trip->arrived_at && !$trip->actual_pickup_at && !$trip->pickup_at && !$trip->completed_at && !$trip->cancelled_at)
                                    <span class="text-gray-400 italic">No timestamps logged</span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="p-4">
                                @if(in_array($trip->status, ['canceled', 'cancelled']))
                                    <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Cancelled</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400 italic">No historical trip records found for this date.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>