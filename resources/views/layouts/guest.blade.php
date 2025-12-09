<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Login - GuestNote</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop')] bg-cover bg-center relative">
            
            <div class="absolute inset-0 bg-blue-900/80 backdrop-blur-sm"></div>

            <div class="relative z-10 w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-2xl overflow-hidden sm:rounded-2xl">
                <div class="flex justify-center mb-6">
                    <a href="/">
                        <div class="flex items-center gap-2">
                             <div class="bg-blue-600 text-white p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <span class="text-2xl font-bold text-gray-800 tracking-tight">GuestNote Admin</span>
                        </div>
                    </a>
                </div>

                {{ $slot }}
                
            </div>

            <div class="relative z-10 mt-8 text-blue-200 text-xs opacity-70">
                &copy; {{ date('Y') }} GuestNote System. Authorized Personnel Only.
            </div>
        </div>
    </body>
</html>