<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Horario - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #ea580c; border-radius: 10px; }

        .calendar-grid {
            display: grid;
            grid-template-columns: 80px repeat(7, 1fr);
        }
        @media (max-width: 768px) {
            .calendar-grid { grid-template-columns: 60px repeat(7, 100px); }
            .calendar-container { overflow-x: auto; }
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden lg:flex sticky top-0 h-screen">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="/Entrenamientos" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>
                <a href="/dieta" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
                </a>
                <a href="/horario" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-calendar-alt w-5"></i> <span>Mi Horario</span>
                </a>
                <a href="/tiendalog" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-shopping-cart w-5 group-hover:text-orange-500"></i> <span>Tienda</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-10">
                <div class="relative w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" placeholder="Buscar en mi agenda..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white">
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

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter italic">Planificación <span class="text-orange-600">Semanal</span></h1>
                    <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] mt-1 italic">Marzo 2026 • Semana de Carga Alta</p>
                </div>
                <div class="flex space-x-3">
                    <div class="flex bg-zinc-950 border border-white/5 p-1 rounded-2xl mr-2">
                        <button class="bg-zinc-800 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest">Semana</button>
                        <button class="text-gray-500 px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:text-white transition">Mes</button>
                    </div>
                    <button class="bg-orange-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/20 active:scale-95 transition italic">
                        <i class="fas fa-plus mr-2"></i> Añadir Evento
                    </button>
                </div>
            </div>

            <div class="calendar-container">
                <div class="bg-zinc-950 border border-white/5 rounded-[32px] overflow-hidden min-w-[800px]">
                    <div class="calendar-grid border-b border-white/5 bg-zinc-900/30">
                        <div class="p-5"></div>
                        @foreach(['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'] as $dia)
                            <div class="p-5 text-center border-l border-white/5">
                                <span class="text-[11px] font-black uppercase tracking-[0.2em] {{ $loop->first ? 'text-orange-600' : 'text-gray-500' }}">{{ $dia }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="relative overflow-y-auto max-h-[500px]">
                        @foreach(['06:00', '08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00'] as $hora)
                        <div class="calendar-grid border-b border-white/5 min-h-[110px]">
                            <div class="p-4 text-right flex items-start justify-end">
                                <span class="text-[10px] font-bold text-gray-600 italic mt-1">{{ $hora }}</span>
                            </div>

                            @for($i = 0; $i < 7; $i++)
                            <div class="border-l border-white/5 p-2 relative group hover:bg-white/[0.02] transition">
                                @if($hora == '08:00' && $i == 0)
                                    <div class="bg-orange-600/10 border-l-4 border-orange-600 p-3 rounded-xl h-full shadow-lg">
                                        <p class="text-[10px] font-black uppercase tracking-tight italic">Pesas: Empuje</p>
                                        <p class="text-[9px] text-orange-500 font-bold mt-1 uppercase">Gym Central</p>
                                    </div>
                                @elseif($hora == '16:00' && $i == 2)
                                    <div class="bg-blue-600/10 border-l-4 border-blue-600 p-3 rounded-xl h-full shadow-lg">
                                        <p class="text-[10px] font-black uppercase tracking-tight italic text-blue-400">Natación</p>
                                        <p class="text-[9px] text-blue-500/70 font-bold mt-1 uppercase">Piscina Club</p>
                                    </div>
                                @elseif($hora == '20:00' && $i == 4)
                                    <div class="bg-green-600/10 border-l-4 border-green-600 p-3 rounded-xl h-full shadow-lg">
                                        <p class="text-[10px] font-black uppercase tracking-tight italic text-green-400">Cheat Meal</p>
                                        <p class="text-[9px] text-green-500/70 font-bold mt-1 uppercase">Cena Social</p>
                                    </div>
                                @endif
                                
                                <button class="absolute bottom-2 right-2 w-6 h-6 bg-zinc-800 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-orange-600">
                                    <i class="fas fa-plus text-[10px]"></i>
                                </button>
                            </div>
                            @endfor
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-zinc-950 p-7 rounded-[32px] border border-white/5 flex items-center space-x-6 hover:border-orange-600/20 transition group">
                    <div class="w-16 h-16 bg-orange-600/10 rounded-[22px] flex items-center justify-center text-orange-600 text-2xl shadow-inner">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-black uppercase tracking-widest italic">Consistencia Semanal</h4>
                        <p class="text-xs text-gray-500 mt-1 italic font-medium">3 de 5 sesiones completadas con éxito.</p>
                        <div class="w-full bg-zinc-900 h-2 rounded-full mt-4 overflow-hidden border border-white/5">
                            <div class="bg-orange-600 h-full rounded-full group-hover:shadow-[0_0_15px_rgba(234,88,12,0.4)] transition-all" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-zinc-950 p-7 rounded-[32px] border border-white/5 flex items-center space-x-6 hover:border-blue-600/20 transition group">
                    <div class="w-16 h-16 bg-zinc-900 rounded-[22px] flex items-center justify-center text-gray-500 text-2xl group-hover:text-blue-500 transition">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black uppercase tracking-widest italic text-gray-400 group-hover:text-white">Días de Descanso</h4>
                        <p class="text-xs text-gray-600 mt-1 italic font-medium">Próximo: Jueves (Mañana) y Domingo.</p>
                        <div class="flex space-x-1 mt-3">
                            <div class="w-6 h-1 bg-zinc-800 rounded-full"></div>
                            <div class="w-6 h-1 bg-zinc-800 rounded-full"></div>
                            <div class="w-6 h-1 bg-zinc-800 rounded-full"></div>
                            <div class="w-6 h-1 bg-blue-600 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>