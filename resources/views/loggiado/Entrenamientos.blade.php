<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrenamientos - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #ea580c; border-radius: 10px; }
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
                <a href="/entrenamientos" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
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
                <button type="submit" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 p-3 text-sm font-bold transition w-full group">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Cerrar Sesión</span>
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-10">
                <div class="relative w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" placeholder="Buscar ejercicio..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white">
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

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter italic">Mi Rutina de <span class="text-orange-600">Hoy</span></h1>
                    <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] mt-1">Lunes: Empuje (Pecho / Hombro / Tríceps)</p>
                </div>
                <div class="flex space-x-3">
                    <button class="bg-zinc-900 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/5 hover:bg-zinc-800 transition">Historial</button>
                    <button class="bg-orange-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/20 active:scale-95 transition">Nueva Rutina</button>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                
                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex flex-col sm:flex-row gap-6 hover:border-orange-600/50 transition duration-500 group">
                    <div class="w-full sm:w-40 h-40 bg-zinc-900 rounded-2xl overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=400&auto=format&fit=crop" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                        <div class="absolute top-2 right-2 bg-orange-600 text-white text-[9px] font-black px-2 py-1 rounded-md italic">PRO</div>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <div class="flex justify-between items-start">
                            <h3 class="text-xl font-black uppercase tracking-tight italic">Press de Banca Inclinado</h3>
                            <input type="checkbox" class="w-6 h-6 rounded-lg bg-zinc-900 border-white/5 text-orange-600 focus:ring-orange-600 cursor-pointer">
                        </div>
                        <p class="text-gray-500 text-xs font-medium mt-1 uppercase tracking-wider">Enfoque: Pectoral Superior</p>
                        
                        <div class="flex gap-3 mt-auto pt-4">
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Series</p>
                                <p class="text-lg font-black italic">4</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Reps</p>
                                <p class="text-lg font-black italic">10-12</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Rest</p>
                                <p class="text-lg font-black text-orange-500 italic">90s</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex flex-col sm:flex-row gap-6 hover:border-orange-600/50 transition duration-500 group">
                    <div class="w-full sm:w-40 h-40 bg-zinc-900 rounded-2xl overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1532384748853-8f54a8f476e2?q=80&w=400&auto=format&fit=crop" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                    </div>
                    <div class="flex-1 flex flex-col">
                        <div class="flex justify-between items-start">
                            <h3 class="text-xl font-black uppercase tracking-tight italic">Press Militar Mancuernas</h3>
                            <input type="checkbox" class="w-6 h-6 rounded-lg bg-zinc-900 border-white/5 text-orange-600 focus:ring-orange-600 cursor-pointer">
                        </div>
                        <p class="text-gray-500 text-xs font-medium mt-1 uppercase tracking-wider">Enfoque: Deltoides Frontal</p>
                        
                        <div class="flex gap-3 mt-auto pt-4">
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Series</p>
                                <p class="text-lg font-black italic">3</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Reps</p>
                                <p class="text-lg font-black italic">12</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Rest</p>
                                <p class="text-lg font-black text-orange-500 italic">60s</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex flex-col sm:flex-row gap-6 hover:border-orange-600/50 transition duration-500 group">
                    <div class="w-full sm:w-40 h-40 bg-zinc-900 rounded-2xl overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1581009146145-b5ef03a7403f?q=80&w=400&auto=format&fit=crop" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                    </div>
                    <div class="flex-1 flex flex-col">
                        <div class="flex justify-between items-start">
                            <h3 class="text-xl font-black uppercase tracking-tight italic">Extensiones Tríceps Polea</h3>
                            <input type="checkbox" class="w-6 h-6 rounded-lg bg-zinc-900 border-white/5 text-orange-600 focus:ring-orange-600 cursor-pointer">
                        </div>
                        <p class="text-gray-500 text-xs font-medium mt-1 uppercase tracking-wider">Enfoque: Cabeza Larga Tríceps</p>
                        
                        <div class="flex gap-3 mt-auto pt-4">
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Series</p>
                                <p class="text-lg font-black italic">4</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Reps</p>
                                <p class="text-lg font-black italic">15</p>
                            </div>
                            <div class="bg-zinc-900 px-4 py-2 rounded-xl border border-white/5 flex-1">
                                <p class="text-[8px] text-gray-600 uppercase font-black">Rest</p>
                                <p class="text-lg font-black text-orange-500 italic">45s</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-zinc-900 to-black border border-orange-600/20 p-8 rounded-[32px] flex flex-col justify-center items-center text-center shadow-2xl">
                    <div class="w-14 h-14 bg-orange-600/10 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-flag-checkered text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-black uppercase tracking-[0.2em] italic">Terminar Sesión</h3>
                    <p class="text-gray-600 text-[10px] mt-2 font-bold uppercase">Guardaremos tu volumen total y tiempo bajo tensión.</p>
                    <button class="mt-6 w-full bg-orange-600 hover:bg-orange-700 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.3em] transition-all shadow-xl shadow-orange-900/20 active:scale-95">
                        REGISTRAR ACTIVIDAD
                    </button>
                </div>

            </div>
        </main>
    </div>

</body>
</html>