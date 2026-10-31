<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mana Ohana - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen flex items-center justify-center p-4 overflow-hidden">
    <!-- Warm Sunset Background Image with Overlay -->
    <div class="absolute inset-0 bg-cover bg-center z-0" style="background-image: url('{{ asset('images/background.png') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-orange-900/30 via-amber-900/20 to-black/40 backdrop-blur-[2px] z-0"></div>

    <!-- Login Card -->
    <div class="relative z-10 bg-white/95 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md border border-white/60">
        <!-- Logo / Header -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-black text-slate-800 tracking-wide">Mana Ohana</h1>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider mt-1">NEMT Dispatch Portal</p>
        </div>
        
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl mb-4 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full border border-slate-200 rounded-xl p-3 text-sm outline-none bg-slate-50/80 focus:bg-white focus:ring-2 focus:ring-orange-500 transition" placeholder="name@manaohana.com">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-200 rounded-xl p-3 text-sm outline-none bg-slate-50/80 focus:bg-white focus:ring-2 focus:ring-orange-500 transition" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-orange-500/25 transition duration-200 text-sm tracking-wide">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>