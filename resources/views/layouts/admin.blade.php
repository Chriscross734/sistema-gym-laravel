<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GymByte Cyber')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .cyber-shadow { border: 1px solid rgba(6, 182, 212, 0.2); box-shadow: 0 0 15px rgba(6, 182, 212, 0.05); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #06b6d4; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#050505] text-white"> 

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 sticky top-0 h-screen hidden lg:flex">
            <div class="text-2xl font-black italic uppercase tracking-tighter mb-10">
                <span class="text-white">Gym</span><span class="text-cyan-500">Byte</span>
            </div>
            <nav class="flex-1 space-y-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 p-3 rounded-2xl text-sm transition group {{ request()->routeIs('admin.dashboard') ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-900/30' : 'text-gray-500 hover:text-white' }}">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.atletas') }}" 
                   class="flex items-center space-x-3 p-3 rounded-2xl text-sm transition group {{ request()->routeIs('admin.atletas') ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-900/30' : 'text-gray-500 hover:text-white' }}">
                    <i class="fas fa-users w-5"></i> <span>Atletas</span>
                </a>
                <a href="{{ route('admin.subscriptions.index') }}" 
                   class="flex items-center space-x-3 p-3 rounded-2xl text-sm transition group {{ request()->routeIs('admin.subscriptions.*') ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-900/30' : 'text-gray-500 hover:text-white' }}">
                    <i class="fas fa-credit-card w-5"></i> <span>Suscripciones</span>
                </a>
                <a href="{{ route('admin.equipamiento') }}" 
                   class="flex items-center space-x-3 p-3 rounded-2xl text-sm transition group {{ request()->routeIs('admin.equipamiento') ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-900/30' : 'text-gray-500 hover:text-white' }}">
                    <i class="fas fa-dumbbell w-5"></i> <span>Equipamiento</span>
                </a>
                <a href="{{ route('admin.reportes') }}" 
                   class="flex items-center space-x-3 p-3 rounded-2xl text-sm transition group {{ request()->routeIs('admin.reportes') ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-900/30' : 'text-gray-500 hover:text-white' }}">
                    <i class="fas fa-chart-bar w-5"></i> <span>Reportes</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-black uppercase italic tracking-tighter">@yield('header_title')</h1>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-1">@yield('header_subtitle')</p>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        {{-- Verificación para evitar errores si no hay login --}}
                        <p class="text-sm font-black uppercase italic">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <p class="text-[10px] text-cyan-500 uppercase tracking-widest font-black">Administrator</p>
                    </div>
                    <div class="w-12 h-12 bg-zinc-900 border border-white/10 rounded-2xl flex items-center justify-center font-black text-xl text-cyan-500 shadow-lg">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </header>

            {{-- Aquí es donde se inyecta el contenido de tus vistas --}}
            @yield('content')
        </main>
    </div>

    {{-- Stack para scripts adicionales si los necesitas --}}
    @stack('scripts')
</body>
</html>