<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Donasiku - @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="bg-gray-50 text-gray-900 antialiased font-sans min-h-screen flex flex-col">

    <!-- NAVIGATION BAR (NAVBAR) -->
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="text-2xl font-bold text-green-600 tracking-wider">
                        Donasiku<span class="text-orange-500">.</span>
                    </a>
                </div>

                <!-- Menu Link Navigasi -->
                <div class="flex space-x-8">
                    <a href="{{ url('/') }}" 
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium border-b-2 {{ Request::is('/') ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} transition">
                        Home
                    </a>
                    <a href="{{ url('/profil') }}" 
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium border-b-2 {{ Request::is('profil') ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} transition">
                        Profil
                    </a>
                    <a href="{{ url('/kontak') }}" 
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium border-b-2 {{ Request::is('kontak') ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} transition">
                        Kontak
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA UTAMA -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-100 py-6 text-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Donasiku. Created by Meyza Putri. All rights reserved.</p>
    </footer>

</body>
</html>