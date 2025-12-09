<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="refresh" content="120;url={{ route('login') }}" />

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            // Fitur Auto Logout Admin (2 Menit Idle)
            let idleTime = 0;
            
            // Setiap 1 menit (60000ms), tambah counter
            setInterval(timerIncrement, 60000); 

            // Reset counter kalau mouse gerak atau ngetik
            document.onmousemove = document.onkeypress = function() {
                idleTime = 0;
            };

            function timerIncrement() {
                idleTime = idleTime + 1;
                if (idleTime >= 2) { // 2 Menit
                    window.location.href = '/logout'; // Tendang keluar
                }
            }
        </script>
    </body>
</html>
