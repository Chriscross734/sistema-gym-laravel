<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Atleta - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #ea580c; }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans selection:bg-orange-600/30">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden lg:flex sticky top-0 h-screen">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="#" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-dumbbell w-5 group-hover:text-orange-500"></i> <span>Entrenamientos</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-utensils w-5 group-hover:text-orange-500"></i> <span>Plan de Dieta</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-chart-line w-5 group-hover:text-orange-500"></i> <span>Estadísticas</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-user w-5 group-hover:text-orange-500"></i> <span>Perfil</span>
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group">
                    <i class="fas fa-sign-out-alt w-5 group-hover:rotate-12 transition"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8">
            <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
                <div class="relative w-full md:w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" placeholder="Buscar rutina o equipo..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white transition-all">
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-black uppercase tracking-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-orange-500 uppercase tracking-[0.2em] font-bold">Atleta Elite</p>
                    </div>
                    <div class="w-12 h-12 bg-zinc-800 border border-white/10 rounded-2xl flex items-center justify-center font-black text-xl text-orange-600 shadow-xl">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <div class="bg-gradient-to-br from-orange-600 to-orange-900 rounded-[32px] p-10 mb-8 relative overflow-hidden shadow-2xl shadow-orange-900/10">
                <div class="relative z-10 max-w-lg">
                    <h1 class="text-4xl font-black uppercase mb-4 leading-tight">¡Es hora de la <br><span class="text-black">acción</span>, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                    <p class="text-white/90 text-sm leading-relaxed font-medium">Tienes 2 entrenamientos pendientes para hoy. Tu racha actual es de <span class="bg-black px-2 py-0.5 rounded text-orange-500">12 días</span>.</p>
                    <button class="mt-8 bg-white text-black px-8 py-3 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-black hover:text-white transition-all duration-300 shadow-xl active:scale-95">
                        Iniciar Rutina
                    </button>
                </div>
                <i class="fas fa-dumbbell absolute -right-10 -bottom-10 text-white/10 text-[240px] -rotate-12"></i>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-zinc-950 p-6 rounded-3xl border border-white/5 hover:border-orange-600/30 transition duration-500">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-10 h-10 bg-orange-600/10 rounded-xl flex items-center justify-center text-orange-600">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <span class="text-[10px] text-green-500 font-bold">+12%</span>
                            </div>
                            <p class="text-2xl font-black tracking-tighter">2,450</p>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mt-1">Kcal Quemadas</p>
                        </div>
                        <div class="bg-zinc-950 p-6 rounded-3xl border border-white/5 hover:border-orange-600/30 transition duration-500">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-10 h-10 bg-blue-600/10 rounded-xl flex items-center justify-center text-blue-500">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <span class="text-[10px] text-gray-500 font-bold">Objetivo: 3L</span>
                            </div>
                            <p class="text-2xl font-black tracking-tighter">1.8 L</p>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mt-1">Hidratación</p>
                        </div>
                        <div class="bg-zinc-950 p-6 rounded-3xl border border-white/5 hover:border-orange-600/30 transition duration-500">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-10 h-10 bg-purple-600/10 rounded-xl flex items-center justify-center text-purple-500">
                                    <i class="fas fa-stopwatch"></i>
                                </div>
                                <span class="text-[10px] text-orange-500 font-bold">Pro</span>
                            </div>
                            <p class="text-2xl font-black tracking-tighter">45 min</p>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mt-1">Tiempo Promedio</p>
                        </div>
                    </div>

                    <div class="bg-zinc-950 p-8 rounded-[32px] border border-white/5">
                        <div class="flex justify-between items-center mb-10">
                            <h3 class="text-sm font-black uppercase tracking-widest italic">Análisis de Desempeño</h3>
                            <select class="bg-zinc-900 text-[10px] font-bold uppercase p-2 rounded-lg border-none outline-none">
                                <option>Esta Semana</option>
                                <option>Mes Pasado</option>
                            </select>
                        </div>
                        <div class="h-56 flex items-end justify-between gap-3">
                            <div class="group relative flex-1">
                                <div class="bg-zinc-900 group-hover:bg-orange-600 rounded-2xl h-24 transition-all duration-500"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-gray-600 uppercase">Lun</p>
                            </div>
                            <div class="group relative flex-1">
                                <div class="bg-zinc-900 group-hover:bg-orange-600 rounded-2xl h-40 transition-all duration-500"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-gray-600 uppercase">Mar</p>
                            </div>
                            <div class="group relative flex-1">
                                <div class="bg-orange-600 rounded-2xl h-52 shadow-lg shadow-orange-600/20"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-orange-600 uppercase font-black">Mie</p>
                            </div>
                            <div class="group relative flex-1">
                                <div class="bg-zinc-900 group-hover:bg-orange-600 rounded-2xl h-32 transition-all duration-500"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-gray-600 uppercase">Jue</p>
                            </div>
                            <div class="group relative flex-1">
                                <div class="bg-zinc-900 group-hover:bg-orange-600 rounded-2xl h-44 transition-all duration-500"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-gray-600 uppercase">Vie</p>
                            </div>
                            <div class="group relative flex-1">
                                <div class="bg-zinc-900 group-hover:bg-orange-600 rounded-2xl h-20 transition-all duration-500"></div>
                                <p class="text-[9px] text-center mt-3 font-bold text-gray-600 uppercase">Sab</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    
                    <div class="bg-zinc-950 p-8 rounded-[32px] border border-white/5 flex flex-col items-center">
                        <h3 class="text-sm font-black uppercase tracking-widest italic mb-8 self-start text-orange-500">Meta Diaria</h3>
                        <div class="relative w-40 h-40 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90">
                                <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="12" fill="transparent" class="text-zinc-900"></circle>
                                <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="12" fill="transparent" stroke-dasharray="440" stroke-dashoffset="110" class="text-orange-600 transition-all duration-1000"></circle>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <p class="text-3xl font-black">75%</p>
                                <p class="text-[8px] uppercase font-bold text-gray-500 tracking-widest">Completado</p>
                            </div>
                        </div>
                        <p class="mt-8 text-center text-xs text-gray-400 leading-relaxed px-4">¡Vas por excelente camino! Solo te falta el 25% para tu objetivo semanal.</p>
                    </div>

                    <div class="bg-zinc-950 p-8 rounded-[32px] border border-white/5">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-sm font-black uppercase tracking-widest italic">Mi Horario</h3>
                            <button class="text-[9px] font-black text-orange-500 uppercase tracking-widest">Ver todo</button>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4 p-4 bg-zinc-900/50 rounded-2xl border border-white/5 hover:bg-zinc-900 transition">
                                <div class="bg-orange-600/20 text-orange-600 w-10 h-10 rounded-xl flex items-center justify-center font-black text-xs">AM</div>
                                <div>
                                    <p class="text-xs font-black uppercase">Cardio Hiit</p>
                                    <p class="text-[9px] text-gray-500 font-bold">07:30 - 08:30</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 p-4 bg-zinc-900/50 rounded-2xl border border-white/5 hover:bg-zinc-900 transition">
                                <div class="bg-blue-600/20 text-blue-500 w-10 h-10 rounded-xl flex items-center justify-center font-black text-xs">PM</div>
                                <div>
                                    <p class="text-xs font-black uppercase">Pecho y Tríceps</p>
                                    <p class="text-[9px] text-gray-500 font-bold">18:00 - 19:30</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 bg-zinc-950 p-8 rounded-[32px] border border-white/5 overflow-x-auto">
                <h3 class="text-sm font-black uppercase tracking-widest italic mb-6">Equipamiento Disponible</h3>
                <table class="w-full text-left min-w-[600px]">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-600 uppercase tracking-widest border-b border-white/5">
                            <th class="pb-4 px-4">Máquina / Equipo</th>
                            <th class="pb-4 px-4">Estado</th>
                            <th class="pb-4 px-4">Ubicación</th>
                            <th class="pb-4 px-4">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        <tr class="border-b border-white/5 hover:bg-white/[0.02] transition">
                            <td class="py-4 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-zinc-900 rounded-lg flex items-center justify-center"><i class="fas fa-dumbbell text-[10px]"></i></div>
                                    <span class="font-bold">Set de Pesas Rusas</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-green-500 uppercase">Disponible</td>
                            <td class="py-4 px-4 text-gray-500 font-bold">Zona A-1</td>
                            <td class="py-4 px-4"><button class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-1.5 rounded-lg font-black text-[9px] uppercase tracking-widest">Reservar</button></td>
                        </tr>
                        <tr class="border-b border-white/5 hover:bg-white/[0.02] transition">
                            <td class="py-4 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-zinc-900 rounded-lg flex items-center justify-center"><i class="fas fa-bicycle text-[10px]"></i></div>
                                    <span class="font-bold">Bicicleta Estática Pro</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-red-500 uppercase">En Uso</td>
                            <td class="py-4 px-4 text-gray-500 font-bold">Zona Cardio</td>
                            <td class="py-4 px-4"><button class="bg-zinc-800 text-gray-400 px-4 py-1.5 rounded-lg font-black text-[9px] uppercase tracking-widest cursor-not-allowed">Esperar</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>