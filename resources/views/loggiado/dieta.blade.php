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
                <a href="#" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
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
                    <h1 class="text-3xl font-black uppercase tracking-tighter italic">Nutrición <span class="text-orange-600">Inteligente</span></h1>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-[0.2em] mt-1">Objetivo: Volumen Limpio / 2,800 kcal diarias</p>
                </div>
                <div class="flex bg-zinc-950 border border-white/5 p-1 rounded-2xl">
                    <button class="bg-orange-600 text-white px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">Hoy</button>
                    <button class="text-gray-500 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:text-white">Semana</button>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Proteínas</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black">180g</p>
                        <span class="text-orange-600 text-xs font-bold">85%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-3">
                        <div class="bg-orange-600 h-1.5 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Carbohidratos</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black">320g</p>
                        <span class="text-blue-500 text-xs font-bold">60%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-3">
                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: 60%"></div>
                    </div>
                </div>
                <div class="bg-zinc-950 p-6 rounded-[24px] border border-white/5">
                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest mb-2">Grasas</p>
                    <div class="flex items-end justify-between">
                        <p class="text-2xl font-black">70g</p>
                        <span class="text-yellow-500 text-xs font-bold">40%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full mt-3">
                        <div class="bg-yellow-500 h-1.5 rounded-full" style="width: 40%"></div>
                    </div>
                </div>
                <div class="bg-orange-600 p-6 rounded-[24px] shadow-lg shadow-orange-900/20">
                    <p class="text-[10px] text-black uppercase font-black tracking-widest mb-2">Restantes</p>
                    <p class="text-2xl font-black text-white">450 kcal</p>
                    <p class="text-[10px] text-white/70 font-bold uppercase mt-3 italic">¡Casi llegas a la meta!</p>
                </div>
            </div>

            <div class="space-y-6">
                
                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 hover:border-orange-600/30 transition group">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center">
                        <span class="text-orange-600 font-black text-xl leading-none">08</span>
                        <span class="text-[10px] text-gray-500 uppercase font-bold">AM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] bg-orange-600/10 text-orange-500 px-2 py-0.5 rounded font-black uppercase tracking-widest">Desayuno</span>
                            <h3 class="text-lg font-black uppercase tracking-tight">Omelette de Claras y Avena</h3>
                        </div>
                        <p class="text-gray-500 text-xs mt-1 italic">4 claras, 1 huevo entero, 60g de avena con canela.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-lg font-black italic">520 kcal</p>
                        <i class="fas fa-check-circle text-orange-600 mt-1"></i>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 hover:border-orange-600/30 transition group">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center">
                        <span class="text-orange-600 font-black text-xl leading-none">12</span>
                        <span class="text-[10px] text-gray-500 uppercase font-bold">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] bg-blue-600/10 text-blue-500 px-2 py-0.5 rounded font-black uppercase tracking-widest">Almuerzo</span>
                            <h3 class="text-lg font-black uppercase tracking-tight">Pollo al Grill con Arroz Jazmín</h3>
                        </div>
                        <p class="text-gray-500 text-xs mt-1 italic">200g de pechuga, 150g de arroz, espárragos al vapor.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-lg font-black italic">740 kcal</p>
                        <i class="fas fa-check-circle text-orange-600 mt-1"></i>
                    </div>
                </div>

                <div class="bg-zinc-900/50 border border-orange-600/20 p-6 rounded-[32px] flex items-center gap-6 relative overflow-hidden">
                    <div class="w-20 h-20 bg-orange-600 text-black rounded-2xl flex flex-col items-center justify-center text-center shadow-lg shadow-orange-900/40">
                        <span class="font-black text-xl leading-none">04</span>
                        <span class="text-[10px] uppercase font-bold">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] bg-black text-orange-500 px-2 py-0.5 rounded font-black uppercase tracking-widest">Pre-Entreno</span>
                            <h3 class="text-lg font-black uppercase tracking-tight">Batido de Proteína y Plátano</h3>
                        </div>
                        <p class="text-gray-300 text-xs mt-1 italic font-medium">1 scoop de Whey, 1 plátano mediano, 5g de Creatina.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-lg font-black italic">310 kcal</p>
                        <button class="bg-black text-white px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest mt-2 hover:bg-orange-600 transition">Consumir</button>
                    </div>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] flex items-center gap-6 hover:border-orange-600/30 transition group opacity-50">
                    <div class="w-20 h-20 bg-zinc-900 rounded-2xl flex flex-col items-center justify-center text-center">
                        <span class="text-gray-600 font-black text-xl leading-none">08</span>
                        <span class="text-[10px] text-gray-500 uppercase font-bold">PM</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] bg-zinc-800 text-gray-500 px-2 py-0.5 rounded font-black uppercase tracking-widest">Cena</span>
                            <h3 class="text-lg font-black uppercase tracking-tight text-gray-400">Salmón con Batata Dulce</h3>
                        </div>
                        <p class="text-gray-600 text-xs mt-1 italic">150g de salmón, 100g de batata, ensalada verde.</p>
                    </div>
                    <div class="text-right hidden md:block">
                        <p class="text-lg font-black italic text-gray-600">620 kcal</p>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>