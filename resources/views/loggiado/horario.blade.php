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
        .calendar-grid {
            display: grid;
            grid-template-columns: 80px repeat(7, 1fr);
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden lg:flex sticky top-0 h-screen">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>
            <nav class="flex-1 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="{{ route('entrenamientos') }}" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>
                <a href="{{ route('dieta') }}" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
                </a>
                <a href="#" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-calendar-alt w-5"></i> <span>Mi Horario</span>
                </a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter italic">Planificación <span class="text-orange-600">Semanal</span></h1>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-[0.2em] mt-1">Marzo 2024 - Semana de Carga Alta</p>
                </div>
                <div class="flex space-x-3">
                    <button class="bg-zinc-900 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/5">Mes</button>
                    <button class="bg-orange-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/20 italic">Añadir Evento</button>
                </div>
            </header>

            <div class="bg-zinc-950 border border-white/5 rounded-[32px] overflow-hidden">
                <div class="calendar-grid border-b border-white/5 bg-zinc-900/50">
                    <div class="p-4"></div> @foreach(['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'] as $dia)
                        <div class="p-4 text-center border-l border-white/5">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">{{ $dia }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="relative overflow-y-auto max-h-[600px]">
                    @foreach(['06:00', '08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00'] as $hora)
                    <div class="calendar-grid border-b border-white/5 min-h-[100px]">
                        <div class="p-4 text-right">
                            <span class="text-[10px] font-bold text-gray-600 italic">{{ $hora }}</span>
                        </div>

                        @for($i = 0; $i < 7; $i++)
                        <div class="border-l border-white/5 p-2 relative group">
                            @if($hora == '08:00' && $i == 0)
                                <div class="bg-orange-600/20 border-l-4 border-orange-600 p-2 rounded-lg h-full transition group-hover:bg-orange-600/30">
                                    <p class="text-[10px] font-black uppercase tracking-tight">Pesas: Empuje</p>
                                    <p class="text-[8px] text-orange-500 font-bold">Gym Central</p>
                                </div>
                            @endif

                            @if($hora == '16:00' && $i == 2)
                                <div class="bg-blue-600/20 border-l-4 border-blue-600 p-2 rounded-lg h-full transition group-hover:bg-blue-600/30">
                                    <p class="text-[10px] font-black uppercase tracking-tight">Natación</p>
                                    <p class="text-[8px] text-blue-500 font-bold">Piscina Olímpica</p>
                                </div>
                            @endif

                            @if($hora == '20:00' && $i == 4)
                                <div class="bg-green-600/20 border-l-4 border-green-600 p-2 rounded-lg h-full transition group-hover:bg-green-600/30">
                                    <p class="text-[10px] font-black uppercase tracking-tight">Cheat Meal</p>
                                    <p class="text-[8px] text-green-500 font-bold">Social</p>
                                </div>
                            @endif
                            
                            <button class="absolute inset-0 flex items-center justify-center bg-white/5 opacity-0 group-hover:opacity-100 transition">
                                <i class="fas fa-plus text-xs text-orange-600"></i>
                            </button>
                        </div>
                        @endfor
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5 flex items-center space-x-6">
                    <div class="w-14 h-14 bg-orange-600/20 rounded-2xl flex items-center justify-center text-orange-600 text-xl">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black uppercase tracking-widest italic">Objetivo de Sesiones</h4>
                        <p class="text-xs text-gray-500 mt-1 italic">Has completado 3 de 5 sesiones esta semana.</p>
                        <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-3 overflow-hidden">
                            <div class="bg-orange-600 h-1.5 rounded-full" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5 flex items-center space-x-6">
                    <div class="w-14 h-14 bg-zinc-900 rounded-2xl flex items-center justify-center text-gray-500 text-xl">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black uppercase tracking-widest italic text-gray-400">Días de Descanso</h4>
                        <p class="text-xs text-gray-600 mt-1 italic">Próximo descanso: Jueves y Domingo.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>