@extends('layouts.admin')

@section('title', 'Dashboard - GymByte Cyber')
@section('header_title', 'Control de Operaciones')
@section('header_subtitle', 'Estado del sistema en tiempo real')

@section('content')
    <div class="flex flex-col xl:flex-row gap-8">
        <div class="flex-1 space-y-8">
            
            <div class="bg-gradient-to-br from-cyan-600 via-cyan-700 to-blue-900 rounded-[32px] p-8 relative overflow-hidden shadow-2xl shadow-cyan-900/20">
                <div class="relative z-10">
                    <h2 class="text-3xl font-black uppercase italic leading-none">Sistema de Gestión <br><span class="text-black/60">Bio-Métrica</span></h2>
                    <p class="text-white/80 mt-4 text-sm font-medium max-w-xs">Análisis de rendimiento completado. El flujo de atletas es estable.</p>
                    <button class="mt-6 bg-white text-cyan-900 px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-cyan-100 transition shadow-lg active:scale-95">Descargar Logs</button>
                </div>
                <i class="fas fa-microchip absolute right-[-20px] bottom-[-20px] text-black/10 text-[180px]"></i>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] group hover:border-cyan-500/50 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-cyan-500/10 rounded-2xl flex items-center justify-center text-cyan-400 transition-transform group-hover:scale-110">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-cyan-400 uppercase tracking-tighter">Live Sync</span>
                    </div>
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest">Atletas Totales</h4>
                    <p class="text-3xl font-black mt-1">{{ $totalAtletas }}</p>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] group hover:border-cyan-500/50 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-cyan-500/10 rounded-2xl flex items-center justify-center text-cyan-400">
                            <i class="fas fa-fingerprint text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-blue-400 uppercase">Verified</span>
                    </div>
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest">Planes Cyber Pro</h4>
                    <p class="text-3xl font-black mt-1">{{ $atletasPro }}</p>
                </div>

                <div class="bg-zinc-950 border border-white/5 p-6 rounded-[32px] group hover:border-cyan-500/50 transition-all duration-500">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-cyan-500/10 rounded-2xl flex items-center justify-center text-cyan-400">
                            <i class="fas fa-wifi text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-cyan-500 animate-pulse">● Online</span>
                    </div>
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest">Ocupación Gym</h4>
                    <p class="text-3xl font-black mt-1">Estimada <span class="text-sm text-gray-700 italic">42</span></p>
                </div>
            </div>

            <div class="bg-zinc-950 border border-white/5 rounded-[32px] p-8 shadow-inner">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-black uppercase italic tracking-tighter text-xl">Estado de <span class="text-cyan-500 font-black">Hardware</span></h3>
                    <a href="{{ route('admin.equipamiento') }}" class="text-xs font-black uppercase text-gray-600 hover:text-cyan-400 transition-colors tracking-widest italic">Explorar Inventario</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="text-[10px] font-black uppercase text-gray-600 border-b border-white/5">
                            <tr>
                                <th class="pb-4">Módulo de Equipo</th>
                                <th class="pb-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr class="border-b border-white/5 group hover:bg-cyan-500/[0.03] transition-colors">
                                <td class="py-4 flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-zinc-900 rounded-xl flex items-center justify-center border border-white/5">
                                        <i class="fas fa-dumbbell text-cyan-500 text-xs"></i>
                                    </div>
                                    <span class="font-bold italic">Sistema de Pesas Hex</span>
                                </td>
                                <td class="py-4 text-right"><span class="text-cyan-400 text-[9px] font-black uppercase italic px-3 py-1 bg-cyan-500/10 rounded-full">Operativo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="w-full xl:w-80 space-y-8">
            
            <div class="bg-zinc-950 border border-white/5 rounded-[32px] p-6 shadow-xl">
                <h3 class="font-black uppercase italic text-sm mb-6 tracking-widest border-l-4 border-cyan-500 pl-4">Últimos <span class="text-cyan-500">Registros</span></h3>
                <div class="space-y-6">
                    @forelse($ultimosAtletas as $reciente)
                    <div class="flex items-center space-x-4 group cursor-pointer transition-all hover:translate-x-1">
                        <div class="w-10 h-10 bg-zinc-900 border border-white/5 rounded-xl flex items-center justify-center text-cyan-500 font-black uppercase group-hover:bg-cyan-500 group-hover:text-black transition-all">
                            {{ substr($reciente->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-black uppercase italic">{{ $reciente->name }}</p>
                            <p class="text-[9px] text-gray-600 font-bold uppercase">
                                {{ $reciente->atleta->plan_tipo ?? 'Sin Perfil' }}
                            </p>
                        </div>
                        <i class="fas fa-chevron-right text-[8px] text-gray-700"></i>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-[10px] text-gray-600 italic uppercase">No hay registros en la red</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-zinc-950 border border-white/5 rounded-[32px] p-6 text-center">
                <h3 class="font-black uppercase italic text-sm mb-6 tracking-widest">Meta <span class="text-cyan-500 font-black">Fiscal</span></h3>
                <div class="relative inline-flex items-center justify-center mb-4">
                    <svg class="w-32 h-32 transform -rotate-90">
                        <circle cx="64" cy="64" r="54" stroke="currentColor" stroke-width="6" fill="transparent" class="text-zinc-900"></circle>
                        <circle cx="64" cy="64" r="54" stroke="currentColor" stroke-width="10" fill="transparent" stroke-dasharray="339.12" stroke-dashoffset="84.78" class="text-cyan-500 drop-shadow-[0_0_8px_rgba(6,182,212,0.5)]"></circle>
                    </svg>
                    <div class="absolute flex flex-col items-center">
                        <span class="text-2xl font-black italic">75%</span>
                        <span class="text-[8px] font-bold text-gray-500 uppercase tracking-tighter">Target</span>
                    </div>
                </div>
                <button class="mt-4 w-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-cyan-500 hover:text-white transition-all italic">Reporte Financiero</button>
            </div>
        </div>
    </div>
@endsection