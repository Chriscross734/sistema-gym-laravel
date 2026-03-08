@extends('layouts.atleta')

@section('title', 'Tienda Oficial')

@section('content')
    <style>
        .product-card:hover .product-img { transform: scale(1.1) rotate(2deg); }
        .custom-scrollbar::-webkit-scrollbar { height: 4px; }
    </style>

    {{-- BANNER PRINCIPAL --}}
    <div class="bg-gradient-to-r from-zinc-900 to-zinc-950 border border-white/5 rounded-[32px] p-8 mb-8 relative overflow-hidden group">
        <div class="relative z-10">
            <span class="text-orange-600 text-[10px] font-black uppercase tracking-[0.3em] animate-pulse">Equipamiento Elite</span>
            <h1 class="text-4xl font-black uppercase mb-2 mt-2 italic">Armería <span class="text-orange-600">GymByte</span></h1>
            <p class="text-gray-400 text-sm max-w-sm">Suplementación y accesorios diseñados para romper tus límites personales.</p>
        </div>
        <i class="fas fa-shopping-cart absolute right-10 top-1/2 -translate-y-1/2 text-white/[0.03] text-[150px] -rotate-12 group-hover:text-orange-600/5 transition-colors duration-700"></i>
    </div>

    {{-- FILTROS DE CATEGORÍA --}}
    <div class="flex space-x-4 mb-8 overflow-x-auto pb-4 custom-scrollbar">
        <button class="bg-orange-600 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/20 whitespace-nowrap">Todos</button>
        <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition whitespace-nowrap">Proteínas</button>
        <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition whitespace-nowrap">Ropa Técnica</button>
        <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition whitespace-nowrap">Accesorios</button>
        <button class="bg-zinc-900 border border-white/5 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 transition whitespace-nowrap">Equipamiento</button>
    </div>

    {{-- GRID DE PRODUCTOS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- PRODUCTO 1 --}}
        <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500 shadow-xl">
            <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                <img src="https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                <div class="absolute top-3 left-3 bg-orange-600 text-white text-[8px] font-black uppercase px-2 py-1 rounded-lg italic shadow-lg shadow-orange-900/40">Best Seller</div>
            </div>
            <div class="px-2 pb-2">
                <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Suplementos</span>
                <h3 class="text-lg font-black mt-1 leading-tight group-hover:text-orange-500 transition-colors">ISO Whey 2KG</h3>
                <p class="text-[10px] text-gray-500 font-bold uppercase">Vainilla Glaciar</p>
                <div class="flex justify-between items-center mt-6">
                    <span class="text-2xl font-black italic">$59.99</span>
                    <button class="w-12 h-12 bg-zinc-900 rounded-2xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90 border border-white/5">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- PRODUCTO 2 --}}
        <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500 shadow-xl">
            <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2fda61?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
            </div>
            <div class="px-2 pb-2">
                <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Ropa Técnica</span>
                <h3 class="text-lg font-black mt-1 leading-tight group-hover:text-orange-500 transition-colors">ByteForce Tech Tee</h3>
                <p class="text-[10px] text-gray-500 font-bold uppercase">Carbon Black</p>
                <div class="flex justify-between items-center mt-6">
                    <span class="text-2xl font-black italic">$29.99</span>
                    <button class="w-12 h-12 bg-zinc-900 rounded-2xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90 border border-white/5">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- PRODUCTO 3 --}}
        <div class="product-card bg-zinc-950 rounded-[32px] border border-white/5 p-4 group hover:border-orange-600/50 transition-all duration-500 shadow-xl">
            <div class="relative aspect-square overflow-hidden rounded-[24px] bg-zinc-900 mb-4">
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80" class="product-img w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                <div class="absolute top-3 left-3 bg-zinc-800 text-white text-[8px] font-black uppercase px-2 py-1 rounded-lg italic">Novedad</div>
            </div>
            <div class="px-2 pb-2">
                <span class="text-orange-500 text-[9px] font-black uppercase tracking-widest italic">Accesorios</span>
                <h3 class="text-lg font-black mt-1 leading-tight group-hover:text-orange-500 transition-colors">Cinto de Poder Pro</h3>
                <p class="text-[10px] text-gray-500 font-bold uppercase">Cuero Reforzado</p>
                <div class="flex justify-between items-center mt-6">
                    <span class="text-2xl font-black italic">$45.00</span>
                    <button class="w-12 h-12 bg-zinc-900 rounded-2xl text-orange-500 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-xl active:scale-90 border border-white/5">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection