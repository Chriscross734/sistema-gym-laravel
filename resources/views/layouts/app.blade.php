<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>GymByte - Panel</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    </head>
    <body class="font-sans antialiased">
        {{-- Detectamos si la ruta actual es la del carnet --}}
        @php $esCarnet = Route::is('atleta.carnet'); @endphp

        <div class="min-h-screen {{ $esCarnet ? 'bg-[#0a0a0a] overflow-hidden' : 'bg-gray-100' }} transition-colors duration-500">
            
            {{-- Solo mostramos la navegación si NO es el carnet para mantener la estética limpia --}}
            @if(!$esCarnet)
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset
            @else
                {{-- Orbes de luz decorativos exclusivos para el diseño de GymByte --}}
                <div class="absolute top-[-10%] right-[-10%] w-[40rem] h-[40rem] bg-orange-600/10 rounded-full blur-[120px] pointer-events-none"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-[30rem] h-[30rem] bg-orange-900/10 rounded-full blur-[100px] pointer-events-none"></div>
            @endif

            <main class="relative z-10">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>