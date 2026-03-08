<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Atleta') - GymByte</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    {{-- Alpine.js (Indispensable para el funcionamiento de los Modals y el Dropdown) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Evita que el modal se vea un segundo antes de que cargue Alpine.js */
        [x-cloak] { display: none !important; }
        
        /* Personalización de la barra de desplazamiento */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #ea580c; }

        /* Animación suave para el dropdown */
        .dropdown-enter {
            transition: all 0.2s ease-out;
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased">

    <div class="flex min-h-screen">
        {{-- SIDEBAR --}}
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden md:flex sticky top-0 h-screen">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('dashboard') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                
                <a href="{{ route('atleta.carnet') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('atleta.carnet') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-id-card w-5"></i> <span>Mi Carnet Digital</span>
                </a>

                <a href="{{ route('entrenamientos') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('entrenamientos') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>

                <a href="{{ route('dieta') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('dieta') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
                </a>

                <a href="{{ route('horario') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('horario') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-calendar-alt w-5"></i> <span>Mi Horario</span>
                </a>

                <a href="{{ route('tiendalog') }}" 
                   class="flex items-center space-x-3 p-3 rounded-xl text-sm transition group font-bold {{ request()->routeIs('tiendalog') ? 'bg-orange-600 text-white shadow-lg shadow-orange-900/40' : 'text-gray-500 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-shopping-cart w-5"></i> <span>Tienda</span>
                </a>
            </nav>

            {{-- LOGOUT (Sidebar) --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group text-left">
                    <i class="fas fa-sign-out-alt w-5 group-hover:scale-110 transition-transform"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 p-8 overflow-y-auto bg-[#0a0a0a]">
            <header class="flex justify-between items-center mb-10">
                {{-- BUSCADOR --}}
                <div class="relative w-96 hidden lg:block">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" placeholder="Buscar rutina o producto..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white">
                </div>

                {{-- PERFIL CON DROPDOWN (AJUSTES) --}}
                <div class="relative ml-auto" x-data="{ open: false }">
                    <div @click="open = !open" @click.away="open = false" class="flex items-center space-x-4 cursor-pointer group select-none">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-black uppercase tracking-tight group-hover:text-orange-500 transition-colors">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-orange-500 uppercase tracking-widest font-bold italic">Atleta Elite</p>
                        </div>
                        <div class="w-12 h-12 bg-zinc-900 border border-white/10 rounded-2xl flex items-center justify-center font-black text-xl text-orange-500 shadow-lg group-hover:border-orange-600 transition overflow-hidden">
                            {{-- Usamos el helper getAvatarUrl que definimos en el Modelo User --}}
                            <img src="{{ Auth::user()->getAvatarUrl() }}" class="w-full h-full object-cover">
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-gray-600 group-hover:text-orange-500 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </div>

                    {{-- MENÚ DESPLEGABLE --}}
                    <div x-show="open" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-[-10px]"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-[-10px]"
                         class="absolute right-0 mt-3 w-60 bg-zinc-950 border border-white/10 rounded-[28px] shadow-2xl z-[100] p-2 overflow-hidden">
                        
                        <div class="p-4 border-b border-white/5 mb-1 bg-zinc-900/50 rounded-t-[20px]">
                            <p class="text-[9px] font-black text-gray-500 uppercase tracking-[0.2em] mb-1">Mi Cuenta</p>
                            <p class="text-xs font-bold truncate text-white">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="p-1 space-y-1">
                            {{-- CONECTADO A LA RUTA DE PERFIL --}}
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 p-3 rounded-xl text-xs font-bold text-gray-400 hover:text-white hover:bg-orange-600 transition group">
                                <div class="w-8 h-8 rounded-lg bg-zinc-900 flex items-center justify-center group-hover:bg-orange-500 transition">
                                    <i class="fas fa-user-cog text-[12px]"></i>
                                </div>
                                <span>Ajustes de Perfil</span>
                            </a>

                            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl text-xs font-bold text-gray-400 hover:text-white hover:bg-orange-600 transition group">
                                <div class="w-8 h-8 rounded-lg bg-zinc-900 flex items-center justify-center group-hover:bg-orange-500 transition">
                                    <i class="fas fa-bell text-[12px]"></i>
                                </div>
                                <span>Notificaciones</span>
                            </a>

                            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl text-xs font-bold text-gray-400 hover:text-white hover:bg-orange-600 transition group">
                                <div class="w-8 h-8 rounded-lg bg-zinc-900 flex items-center justify-center group-hover:bg-orange-500 transition">
                                    <i class="fas fa-question-circle text-[12px]"></i>
                                </div>
                                <span>Centro de Ayuda</span>
                            </a>
                        </div>

                        <div class="border-t border-white/5 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}" class="p-1">
                            @csrf
                            <button type="submit" class="flex items-center space-x-3 p-3 rounded-xl text-xs font-bold text-red-500/80 hover:text-white hover:bg-red-600 transition w-full text-left group">
                                <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center group-hover:bg-red-500 transition">
                                    <i class="fas fa-power-off text-[12px]"></i>
                                </div>
                                <span>Cerrar Sesión</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Aquí se inyecta el contenido de tus vistas --}}
            <div class="min-h-screen">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>