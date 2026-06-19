<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'MiniSEO' }} - {{ config('app.name') }}</title>
    <link rel="manifest" href="/manifest.json">
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    {{-- Navbar --}}
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center space-x-4">
                    <a href="/" class="font-bold text-lg">🏹 MiniSEO</a>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.events') }}" class="text-sm hover:text-blue-200">Events</a>
                            <a href="{{ route('admin.athletes') }}" class="text-sm hover:text-blue-200">Atlet</a>
                            <a href="{{ route('admin.targets') }}" class="text-sm hover:text-blue-200">Target</a>
                        @endif
                        <a href="{{ route('ranking') }}" class="text-sm hover:text-blue-200">Ranking</a>
                        <a href="{{ route('live') }}" class="text-sm hover:text-blue-200">Live</a>
                    @endauth
                </div>
                <div class="flex items-center space-x-3">
                    @auth
                        <span class="text-sm text-blue-200">{{ Auth::user()->name }}</span>
                        <span class="text-xs bg-blue-500 px-2 py-0.5 rounded">{{ Auth::user()->role }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm hover:text-red-200">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm hover:text-blue-200">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-4 py-6">
        {{ $slot }}
    </main>

    @livewireScripts
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js');
        }
    </script>
</body>
</html>
