<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Renbang Pramuka Jabar') }} - Masuk Sistem</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 min-h-screen flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-4xl bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-200 flex flex-col md:flex-row">
            <!-- Sisi Kiri: Branding Minimalist Dark Gray -->
            <div class="md:w-5/12 bg-gray-900 p-8 text-white flex flex-col justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-8">
                        <img src="{{ asset('logo.png') }}" alt="Logo Kwarda Jabar" class="h-12 w-auto bg-white/10 p-1.5 rounded-lg">
                        <div>
                            <span class="text-[10px] tracking-widest uppercase font-semibold text-gray-400">Kwarda Jabar</span>
                            <h2 class="text-sm font-bold tracking-wider uppercase text-white">RENBANG JABAR</h2>
                        </div>
                    </div>

                    <div>
                        <div class="inline-block px-2.5 py-1 rounded text-[10px] font-semibold bg-gray-800 text-gray-300 border border-gray-700 mb-3">
                            renbang.pramukajabar.id
                        </div>
                        <h1 class="text-xl font-bold tracking-tight text-white mb-2">Modul Perencanaan</h1>
                        <p class="text-gray-400 text-xs leading-relaxed">
                            Master perencanaan kerja tahunan/multitahun Kwartir Daerah Gerakan Pramuka Jawa Barat. Terintegrasi, transparan, dan terukur per bidang.
                        </p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-800 text-[11px] text-gray-500 flex items-center justify-between">
                    <span>© {{ date('Y') }} Renbang Pramuka Jabar</span>
                    <span class="font-medium text-gray-400">Kwarda Jawa Barat</span>
                </div>
            </div>

            <!-- Sisi Kanan: Form Login -->
            <div class="md:w-7/12 p-8 sm:p-10 bg-white flex flex-col justify-center">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
