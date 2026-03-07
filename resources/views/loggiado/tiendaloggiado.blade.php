<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Oficial - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a0a; }
        ::-webkit-scrollbar-thumb { background: #ea580c; border-radius: 10px; }
        
        .product-card:hover .product-img { transform: scale(1.1) rotate(2deg); }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-zinc-950 border-r border-white/5 flex flex-col p-6 hidden md:flex sticky top-0 h-screen">
            <div class="flex items-center space-x-3 mb-10">
                <div class="text-2xl font-black italic uppercase tracking-tighter">
                    <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition">
                    <i class="fas fa-th-large w-5"></i> <span>Dashboard</span>
                </a>
                <a href="/entrenamientos" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition">
                    <i class="fas fa-dumbbell w-5"></i> <span>Entrenamientos</span>
                </a>
                <a href="/dieta" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition">
                    <i class="fas fa-utensils w-5"></i> <span>Plan de Dieta</span>
                </a>
                <a href="/horario" class="flex items-center space-x-3 text-gray-500 hover:text-white p-3 rounded-xl text-sm transition">
                    <i class="fas fa-calendar-alt w-5"></i> <span>Mi Horario</span>
                </a>
                <a href="/tiendalog" class="flex items-center space-x-3 bg-orange-600 text-white p-3 rounded-xl font-bold text-sm shadow-lg shadow-orange-900/20">
                    <i class="fas fa-shopping-cart w-5"></i> <span>Tienda Oficial</span>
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
                    <input type="text" placeholder="Buscar productos..." class="w-full bg-zinc-900 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white">
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative mr-4 cursor-pointer">
                        <i class="fas fa-shopping-bag text-xl text-gray-400 hover:text-orange-600 transition"></i>
                        <span class="absolute -top-2 -right-2 bg-orange-600 text-white text-[9px] font-black rounded-full w-4 h-4 flex items-center justify-center">3</span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black uppercase">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Atleta Pro</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center font-black text-xl text-white shadow-lg shadow-orange-900/20">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <div class="bg-gradient-to-r from-zinc-900 to-zinc-950 border border-white/5 rounded-[32px] p-8 mb-8 relative overflow-hidden">
                <div class="relative z-10">
                    <span class="text-orange-600 text-[10px] font-black uppercase tracking-[0.3em]">Equipamiento Elite</span>
                    <h1 class="text-4xl font-black uppercase mb-2 mt-2 italic">Armería <span class="text-orange-600">GymByte</span></h1>
                    <p class="text-gray-400 text-sm max-w-sm">Suplementación y accesorios diseñados para romper tus límites personales.</p>
                </div>
                <i class="fas fa-shopping-cart absolute right-10 top-1/2 -translate-y-1/2 text-white/[0.03] text-[150px] -rotate-12"></i>
            </div>

            <div class="flex space-x-4 mb-8 overflow-x-auto pb-2">
                <button class="bg-orange-600 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">Todos</button>
                <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition">Proteínas</button>
                <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition">Ropa</button>
                <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition">Accesorios</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500">
                    <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                        <img src="https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                        <div class="absolute top-3 left-3 bg-orange-600 text-white text-[8px] font-black uppercase px-2 py-1 rounded-lg italic shadow-lg shadow-orange-900/40">Best Seller</div>
                    </div>
                    <div class="px-2 pb-2">
                        <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Suplementos</span>
                        <h3 class="text-lg font-black mt-1 leading-tight">ISO Whey 2KG</h3>
                        <p class="text-[10px] text-gray-500 font-bold uppercase">Vainilla Glaciar</p>
                        <div class="flex justify-between items-center mt-6">
                            <span class="text-2xl font-black italic">$59.99</span>
                            <button class="w-10 h-10 bg-zinc-900 rounded-xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500">
                    <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                        <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2fda61?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                    </div>
                    <div class="px-2 pb-2">
                        <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Ropa Técnica</span>
                        <h3 class="text-lg font-black mt-1 leading-tight">ByteForce Tech Tee</h3>
                        <p class="text-[10px] text-gray-500 font-bold uppercase">Carbon Black</p>
                        <div class="flex justify-between items-center mt-6">
                            <span class="text-2xl font-black italic">$29.99</span>
                            <button class="w-10 h-10 bg-zinc-900 rounded-xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500">
                    <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                        <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                        <div class="absolute top-3 left-3 bg-zinc-800 text-white text-[8px] font-black uppercase px-2 py-1 rounded-lg italic">Novedad</div>
                    </div>
                    <div class="px-2 pb-2">
                        <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Accesorios</span>
                        <h3 class="text-lg font-black mt-1 leading-tight">Cinto de Poder Pro</h3>
                        <p class="text-[10px] text-gray-500 font-bold uppercase">Cuero Reforzado</p>
                        <div class="flex justify-between items-center mt-6">
                            <span class="text-2xl font-black italic">$45.00</span>
                            <button class="w-10 h-10 bg-zinc-900 rounded-xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>