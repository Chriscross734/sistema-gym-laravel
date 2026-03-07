<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Atleta - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#0a0a0a] text-white font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden md:flex">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="/Entrenamientos" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>
                <a href="/dieta" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
                </a>
                <a href="/horario" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-calendar-alt w-5"></i> <span>Mi Horario</span>
                </a>
                <a href="/tiendalog" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-shopping-cart w-5 group-hover:text-orange-500"></i> <span>Tienda</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-10">
                <div class="relative w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" placeholder="Buscar rutina..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none">
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-black uppercase">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Atleta Pro</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center font-black text-xl text-white shadow-lg shadow-orange-900/20">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <div class="bg-gradient-to-r from-orange-600 to-orange-800 rounded-[32px] p-8 mb-8 relative overflow-hidden">
                <div class="relative z-10 max-w-md">
                    <h1 class="text-3xl font-black uppercase mb-2">¡Bienvenido de nuevo, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                    <p class="text-white/80 text-sm leading-relaxed">Entrenar no es solo un hábito, es tu estilo de vida. Hoy es un gran día para romper tus marcas personales.</p>
                    <button class="mt-6 bg-black text-white px-6 py-2 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-zinc-900 transition shadow-xl">
                        Ver progreso
                    </button>
                </div>
                <i class="fas fa-fire absolute right-10 top-1/2 -translate-y-1/2 text-white/10 text-[180px] -rotate-12"></i>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-10 h-10 bg-orange-600/20 rounded-lg flex items-center justify-center text-orange-600">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Calorías</span>
                    </div>
                    <p class="text-2xl font-black">1,520 <span class="text-xs text-gray-600 italic">kcal</span></p>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-lg flex items-center justify-center text-blue-500">
                            <i class="fas fa-walking"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pasos</span>
                    </div>
                    <p class="text-2xl font-black">7,842 <span class="text-xs text-gray-600 italic">pasos</span></p>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-10 h-10 bg-green-600/20 rounded-lg flex items-center justify-center text-green-500">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Ritmo</span>
                    </div>
                    <p class="text-2xl font-black">72 <span class="text-xs text-gray-600 italic">bpm</span></p>
                </div>
            </div>

            <div class="bg-zinc-950 p-8 rounded-[32px] border border-white/5">
                <h3 class="text-lg font-black uppercase mb-6 italic">Actividad Semanal</h3>
                <div class="h-48 flex items-end justify-between space-x-2">
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[40%] hover:bg-orange-600 transition"></div>
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[70%] hover:bg-orange-600 transition"></div>
                    <div class="w-full bg-orange-600 rounded-t-lg h-[90%]"></div>
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[50%] hover:bg-orange-600 transition"></div>
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[65%] hover:bg-orange-600 transition"></div>
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[30%] hover:bg-orange-600 transition"></div>
                    <div class="w-full bg-zinc-900 rounded-t-lg h-[80%] hover:bg-orange-600 transition"></div>
                </div>
            </div>
        </main>

        <aside class="w-80 bg-black p-8 border-l border-white/5 hidden xl:block">
            <h3 class="text-lg font-black uppercase mb-8">Mi Horario</h3>
            
            <div class="space-y-6">
                <div class="flex items-center space-x-4 p-4 bg-zinc-950 rounded-2xl border border-white/5">
                    <div class="bg-orange-600/20 text-orange-600 w-12 h-12 rounded-xl flex items-center justify-center font-bold">Lun</div>
                    <div>
                        <p class="text-sm font-black">Running</p>
                        <p class="text-[10px] text-gray-500 uppercase font-bold">07:00 AM</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-zinc-950 rounded-2xl border border-white/5">
                    <div class="bg-blue-600/20 text-blue-500 w-12 h-12 rounded-xl flex items-center justify-center font-bold">Mar</div>
                    <div>
                        <p class="text-sm font-black">Natación</p>
                        <p class="text-[10px] text-gray-500 uppercase font-bold">06:30 PM</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 p-4 bg-zinc-950 rounded-2xl border border-white/5">
                    <div class="bg-orange-600/20 text-orange-600 w-12 h-12 rounded-xl flex items-center justify-center font-bold">Mie</div>
                    <div>
                        <p class="text-sm font-black">Pesas</p>
                        <p class="text-[10px] text-gray-500 uppercase font-bold">08:00 AM</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

</body>
</html>