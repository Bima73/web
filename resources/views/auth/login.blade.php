<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0f1117] text-white min-h-screen flex items-center justify-center" style="font-family: 'Inter', sans-serif;">
    <div class="w-full max-w-sm px-6 py-10">
        <!-- Logo -->
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-2xl font-bold tracking-wide text-white">QuickPOS</h1>
            <p class="text-gray-400 text-sm mt-1">Sistem Point of Sale Modern</p>
        </div>

        <!-- Error -->
        @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 mb-6 text-red-400 text-sm text-center">
            {{ $errors->first() }}
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', 'owner@quickpos.com') }}"
                    class="w-full bg-[#1a1f2e] border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="owner@quickpos.com" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password"
                    class="w-full bg-[#1a1f2e] border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="••••••••" required>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-400">
                    <input type="checkbox" name="remember" class="rounded bg-gray-700 border-gray-600 text-blue-500">
                    Ingat saya
                </label>
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 rounded-xl transition-all duration-200 hover:shadow-lg hover:shadow-blue-500/30 mt-2">
                Masuk
            </button>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-8 p-4 bg-[#1a1f2e] rounded-xl border border-gray-700/50">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Demo Akun</p>
            <div class="space-y-1">
                <p class="text-sm text-gray-300"><span class="text-blue-400">Owner:</span> owner@quickpos.com / password</p>
                <p class="text-sm text-gray-300"><span class="text-green-400">Kasir:</span> kasir@quickpos.com / password</p>
            </div>
        </div>

        <p class="text-center text-gray-600 text-xs mt-8">QuickPOS v2.4.0 — Made with ❤️ by Antigravity</p>
    </div>
</body>
</html>
