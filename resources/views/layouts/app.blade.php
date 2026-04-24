<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gestion des Plaintes') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.18);
            }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-800 bg-gradient-to-br from-indigo-50 via-white to-pink-50 min-h-screen overflow-hidden">
        
        <!-- Decorative background elements -->
        <div class="fixed top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob pointer-events-none z-0"></div>
        <div class="fixed top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000 pointer-events-none z-0"></div>
        <div class="fixed -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000 pointer-events-none z-0"></div>

        <div class="relative z-10 flex h-screen overflow-hidden">
            <!-- Sidebar Navigation -->
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col overflow-y-auto overflow-x-hidden scroll-smooth relative">
                
                <!-- Header (if set) -->
                @isset($header)
                    <header class="glass shadow-sm md:rounded-b-3xl mx-0 sm:mx-6 lg:mx-8 md:mt-4 sticky top-0 md:top-4 z-40 transition-all duration-300 hover:shadow-md border-b border-white/20 md:border-t md:border-x">
                        <div class="py-4 px-4 sm:px-6 lg:px-8 flex items-center mt-16 md:mt-0">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 mt-16 md:mt-0">
                    {{ $slot }}
                </main>
                
                <!-- Simple Footer inside scroll area -->
                <footer class="text-center py-6 text-gray-500 text-sm border-t border-white/30 mt-auto">
                    &copy; {{ date('Y') }} Gestion des Plaintes. Tous droits réservés.
                </footer>
            </div>
        </div>
    </body>
</html>
