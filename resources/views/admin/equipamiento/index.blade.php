@extends('layouts.admin')

@section('title', 'Equipamiento - GymByte Cyber')
@section('header_title', 'Inventario de Hardware')
@section('header_subtitle', 'Monitoreo de máquinas y mantenimiento')

@section('content')
    <div class="flex justify-end mb-8">
        <button class="bg-zinc-900 border border-cyan-500/30 text-cyan-400 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-cyan-500 hover:text-white transition-all shadow-lg shadow-cyan-900/10 active:scale-95">
            <i class="fas fa-plus-circle mr-2"></i> Añadir Máquina
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-zinc-900/30 p-6 rounded-[2rem] border border-white/5 shadow-xl">
            <p class="text-[10px] font-black text-gray-500 uppercase italic mb-1">Total Unidades</p>
            <p class="text-3xl font-black italic">148</p>
        </div>
        <div class="bg-zinc-900/30 p-6 rounded-[2rem] border border-white/5 border-l-4 border-l-cyan-500 shadow-xl">
            <p class="text-[10px] font-black text-gray-500 uppercase italic mb-1">Operativas</p>
            <p class="text-3xl font-black italic text-cyan-400">142</p>
        </div>
        <div class="bg-zinc-900/30 p-6 rounded-[2rem] border border-white/5 border-l-4 border-l-yellow-500 shadow-xl">
            <p class="text-[10px] font-black text-gray-500 uppercase italic mb-1">En Revisión</p>
            <p class="text-3xl font-black italic text-yellow-500">4</p>
        </div>
        <div class="bg-zinc-900/30 p-6 rounded-[2rem] border border-white/5 border-l-4 border-l-red-600 shadow-xl">
            <p class="text-[10px] font-black text-gray-500 uppercase italic mb-1">Fuera de Servicio</p>
            <p class="text-3xl font-black italic text-red-600">2</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <div class="bg-zinc-950 border border-white/5 rounded-[2.5rem] p-6 group hover:border-cyan-500/50 transition-all duration-500 shadow-2xl">
            <div class="relative h-48 bg-zinc-900 rounded-[2rem] mb-6 overflow-hidden flex items-center justify-center">
                <i class="fas fa-running text-6xl text-cyan-500/20 group-hover:scale-110 transition-transform duration-500"></i>
                <span class="absolute top-4 right-4 bg-cyan-500 text-black text-[9px] font-black px-3 py-1 rounded-full uppercase italic">Cardio</span>
            </div>
            
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-black uppercase italic leading-tight">Cinta T-900 Pro</h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Serial: #GBX-CARD-01</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-cyan-400 uppercase">92% Vida Útil</span>
                </div>
            </div>

            <div class="w-full bg-zinc-900 h-2 rounded-full mb-6 overflow-hidden border border-white/5">
                <div class="bg-cyan-500 h-full w-[92%] shadow-[0_0_10px_#06b6d4]"></div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-white/5">
                <div class="flex flex-col">
                    <span class="text-[8px] text-gray-600 font-black uppercase">Último Manto.</span>
                    <span class="text-xs font-bold italic text-gray-300">15 Oct 2025</span>
                </div>
                <button class="bg-zinc-900 hover:bg-white hover:text-black p-3 rounded-xl transition-all">
                    <i class="fas fa-tools text-xs"></i>
                </button>
            </div>
        </div>

        <div class="bg-zinc-950 border border-white/5 rounded-[2.5rem] p-6 group hover:border-yellow-500/50 transition-all duration-500 shadow-2xl">
            <div class="relative h-48 bg-zinc-900 rounded-[2rem] mb-6 overflow-hidden flex items-center justify-center">
                <i class="fas fa-dumbbell text-6xl text-yellow-500/20 group-hover:scale-110 transition-transform duration-500"></i>
                <span class="absolute top-4 right-4 bg-yellow-500 text-black text-[9px] font-black px-3 py-1 rounded-full uppercase italic">Fuerza</span>
            </div>
            
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-black uppercase italic leading-tight">Prensa de Pierna G3</h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Serial: #GBX-STRG-44</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-yellow-500 uppercase italic">45% Requiere Cambio</span>
                </div>
            </div>

            <div class="w-full bg-zinc-900 h-2 rounded-full mb-6 overflow-hidden border border-white/5">
                <div class="bg-yellow-500 h-full w-[45%] shadow-[0_0_10px_#eab308]"></div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-white/5">
                <div class="flex flex-col">
                    <span class="text-[8px] text-gray-600 font-black uppercase italic text-yellow-500">Manto. Programado</span>
                    <span class="text-xs font-bold italic text-white underline decoration-yellow-500">Mañana, 08:00 AM</span>
                </div>
                <button class="bg-yellow-500 text-black p-3 rounded-xl transition-all shadow-lg shadow-yellow-900/20">
                    <i class="fas fa-wrench text-xs"></i>
                </button>
            </div>
        </div>

        <div class="bg-zinc-950 border border-white/5 rounded-[2.5rem] p-6 group hover:border-cyan-500/50 transition-all duration-500 shadow-2xl">
            <div class="relative h-48 bg-zinc-900 rounded-[2rem] mb-6 overflow-hidden flex items-center justify-center">
                <i class="fas fa-bicycle text-6xl text-cyan-500/20 group-hover:scale-110 transition-transform duration-500"></i>
                <span class="absolute top-4 right-4 bg-cyan-500 text-black text-[9px] font-black px-3 py-1 rounded-full uppercase italic">Spinning</span>
            </div>
            
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-black uppercase italic leading-tight">Bike Cyber-V2</h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Serial: #GBX-SPIN-09</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-cyan-400 uppercase">100% Nueva</span>
                </div>
            </div>

            <div class="w-full bg-zinc-900 h-2 rounded-full mb-6 overflow-hidden border border-white/5">
                <div class="bg-cyan-500 h-full w-[100%] shadow-[0_0_10px_#06b6d4]"></div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-white/5">
                <div class="flex flex-col">
                    <span class="text-[8px] text-gray-600 font-black uppercase">Último Manto.</span>
                    <span class="text-xs font-bold italic text-gray-300">N/A</span>
                </div>
                <button class="bg-zinc-900 hover:bg-white hover:text-black p-3 rounded-xl transition-all">
                    <i class="fas fa-tools text-xs"></i>
                </button>
            </div>
        </div>

    </div>
@endsection