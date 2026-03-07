<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan de Dieta - GymByte</title>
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
                <a href="/Entrenamientos" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition group">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>
                <a href="/dieta" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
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
                    <input type="text" placeholder="Buscar alimento o receta..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white">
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
                    <h1 class="text-3xl font-black uppercase tracking-tighter italic">Nutrición <span class="text-orange-600">Inteligente</span></h1>
                    <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] mt-1">Objetivo: Volumen Limpio / 2,800 kcal diarias</p>
                </div>
                <div class="flex bg-zinc-950 border border-white/5 p-1 rounded-2xl">
                    <button class="bg-orange-600 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">Hoy</button>
                    <button class="text-gray-500 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:text-white transition">Semana</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="bg-zinc-950 p-6 rounded-[28px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Proteínas</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black italic">180g</p>
                        <span class="text-orange-600 text-[10px] font-black">85%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-4">
                        <div class="bg-orange-600 h-1.5 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[28px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Carbohidratos</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black italic">320g</p>
                        <span class="text-blue-500 text-[10px] font-black">60%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-4">
                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: 60%"></div>
                    </div>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[28px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Grasas</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black italic">70g</p>
                        <span class="text-yellow-500 text-[10px] font-black">40%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-4">
                        <div class="bg-yellow-500 h-1.5 rounded-full" style="width: 40%"></div>
                    </div>
                </div>
                <div class="bg-orange-600 p-6 rounded-[28px] shadow-xl shadow-orange-900/20">
                    <p class="text-[10px] text-black uppercase font-black tracking-widest mb-2 italic">Faltan hoy</p>
                    <p class="text-2xl font-black text-white italic">450 <span class="text-xs uppercase">kcal</span></p>
                    <div class="mt-4 flex items-center space-x-2">
                        <i class="fas fa-fire text-white/50 text-xs"></i>
                        <span class="text-[9px] text-white/80 font-black uppercase tracking-widest">¡Casi en la meta!</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                
                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 hover:border-orange-600/30 transition duration-500 group">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center border border-white/5">
                        <span class="text-orange-600 font-black text-xl italic leading-none">08</span>
                        <span class="text-[9px] text-gray-500 uppercase font-black">AM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-[9px] bg-orange-600/10 text-orange-500 px-2 py-0.5 rounded-lg font-black uppercase tracking-widest">Desayuno</span>
                            <h3 class="text-lg font-black uppercase tracking-tight italic">Omelette de Claras y Avena</h3>
                        </div>
                        <p class="text-gray-500 text-xs mt-1 font-medium">4 claras, 1 huevo entero, 60g de avena con canela.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-xl font-black italic">520 kcal</p>
                        <i class="fas fa-check-circle text-orange-600 mt-2 text-lg"></i>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 hover:border-orange-600/30 transition duration-500 group">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center border border-white/5">
                        <span class="text-orange-600 font-black text-xl italic leading-none">12</span>
                        <span class="text-[9px] text-gray-500 uppercase font-black">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-[9px] bg-blue-600/10 text-blue-500 px-2 py-0.5 rounded-lg font-black uppercase tracking-widest">Almuerzo</span>
                            <h3 class="text-lg font-black uppercase tracking-tight italic">Pollo al Grill con Arroz Jazmín</h3>
                        </div>
                        <p class="text-gray-500 text-xs mt-1 font-medium">200g de pechuga, 150g de arroz, espárragos al vapor.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-xl font-black italic">740 kcal</p>
                        <i class="fas fa-check-circle text-orange-600 mt-2 text-lg"></i>
                    </div>
                </div>

                <div class="bg-zinc-900 border border-orange-600/30 p-6 rounded-[32px] flex items-center gap-6 relative overflow-hidden shadow-2xl shadow-orange-900/10">
                    <div class="w-20 h-20 bg-orange-600 text-black rounded-2xl flex flex-col items-center justify-center text-center shadow-lg shadow-orange-900/40">
                        <span class="font-black text-xl italic leading-none">04</span>
                        <span class="text-[9px] uppercase font-black">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-[9px] bg-black text-orange-500 px-2 py-0.5 rounded-lg font-black uppercase tracking-widest">Pre-Entreno</span>
                            <h3 class="text-lg font-black uppercase tracking-tight italic">Batido de Proteína y Plátano</h3>
                        </div>
                        <p class="text-gray-300 text-xs mt-1 font-medium italic">1 scoop de Whey, 1 plátano mediano, 5g de Creatina.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-xl font-black italic">310 kcal</p>
                        <button class="bg-black text-white px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest mt-2 hover:bg-orange-600 transition-all active:scale-95 shadow-xl">Consumir</button>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 opacity-40 hover:opacity-100 transition duration-500 group">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center border border-white/5">
                        <span class="text-gray-600 font-black text-xl italic leading-none group-hover:text-orange-600">08</span>
                        <span class="text-[9px] text-gray-500 uppercase font-black">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-[9px] bg-zinc-800 text-gray-500 px-2 py-0.5 rounded-lg font-black uppercase tracking-widest">Cena</span>
                            <h3 class="text-lg font-black uppercase tracking-tight italic text-gray-400 group-hover:text-white">Salmón con Batata Dulce</h3>
                        </div>
                        <p class="text-gray-600 text-xs mt-1 font-medium">150g de salmón, 100g de batata, ensalada verde.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-xl font-black italic text-gray-600 group-hover:text-white">620 kcal</p>
                        <i class="far fa-circle text-gray-800 mt-2 text-lg group-hover:text-orange-600/30"></i>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>