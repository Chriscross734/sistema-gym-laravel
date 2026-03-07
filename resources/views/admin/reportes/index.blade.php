@extends('layouts.admin')

@section('title', 'Reportes - GymByte Cyber')
@section('header_title', 'Data Intelligence')
@section('header_subtitle', 'Análisis de rendimiento semestral')

@section('content')
    <style>
        .glass-panel { background: rgba(255, 255, 255, 0.01); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>

    <div class="flex justify-end mb-8">
        <button class="bg-zinc-900 hover:bg-zinc-800 text-white px-5 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/5 transition active:scale-95 shadow-xl">
            <i class="fas fa-download mr-2"></i> Exportar PDF
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-cyan-500/10 rounded-full blur-3xl group-hover:bg-cyan-500/20 transition-all"></div>
            <p class="text-[10px] font-black text-cyan-500 uppercase tracking-widest italic mb-2">Ingresos Brutos</p>
            <div class="flex items-end space-x-3">
                <span class="text-4xl font-black italic">$42,850</span>
                <span class="text-green-500 text-[10px] font-black mb-1">+15.4%</span>
            </div>
        </div>

        <div class="glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group">
            <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest italic mb-2">Nuevos Atletas</p>
            <div class="flex items-end space-x-3">
                <span class="text-4xl font-black italic">124</span>
                <span class="text-cyan-500 text-[10px] font-black mb-1">+8.2%</span>
            </div>
        </div>

        <div class="glass-panel p-8 rounded-[2.5rem] relative overflow-hidden group">
            <p class="text-[10px] font-black text-red-500 uppercase tracking-widest italic mb-2">Churn Rate (Bajas)</p>
            <div class="flex items-end space-x-3">
                <span class="text-4xl font-black italic">1.2%</span>
                <span class="text-red-500 text-[10px] font-black mb-1">-0.5%</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="glass-panel p-8 rounded-[3rem]">
            <h3 class="text-sm font-black uppercase italic tracking-widest mb-10 text-gray-400">Crecimiento Mensual (Revenue)</h3>
            <div class="flex items-end justify-between h-64 px-4">
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-zinc-800 w-12 h-32 rounded-t-xl relative group">
                        <div class="absolute bottom-0 w-full bg-cyan-500 h-[60%] rounded-t-xl group-hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all duration-700"></div>
                    </div>
                    <span class="text-[10px] font-black text-gray-600 uppercase italic">Ene</span>
                </div>
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-zinc-800 w-12 h-32 rounded-t-xl relative group">
                        <div class="absolute bottom-0 w-full bg-cyan-500 h-[75%] rounded-t-xl group-hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all duration-700"></div>
                    </div>
                    <span class="text-[10px] font-black text-gray-600 uppercase italic">Feb</span>
                </div>
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-zinc-800 w-12 h-32 rounded-t-xl relative group">
                        <div class="absolute bottom-0 w-full bg-cyan-600 h-[90%] rounded-t-xl shadow-[0_0_15px_rgba(6,182,212,0.3)] group-hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all duration-700"></div>
                    </div>
                    <span class="text-[10px] font-black text-cyan-500 uppercase italic">Mar</span>
                </div>
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-zinc-800 w-12 h-32 rounded-t-xl relative group">
                        <div class="absolute bottom-0 w-full bg-cyan-500 h-[50%] rounded-t-xl group-hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all duration-700"></div>
                    </div>
                    <span class="text-[10px] font-black text-gray-600 uppercase italic">Abr</span>
                </div>
            </div>
        </div>

        <div class="glass-panel p-8 rounded-[3rem] flex flex-col justify-center">
            <h3 class="text-sm font-black uppercase italic tracking-widest mb-10 text-gray-400">Distribución de Membresías</h3>
            <div class="space-y-6">
                <div>
                    <div class="flex justify-between text-[10px] font-black uppercase mb-2 italic">
                        <span>Cyber Pro Elite</span>
                        <span class="text-cyan-500">65%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-3 rounded-full overflow-hidden border border-white/5">
                        <div class="bg-cyan-500 h-full w-[65%] shadow-[0_0_10px_rgba(6,182,212,0.4)]"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[10px] font-black uppercase mb-2 italic">
                        <span>Standard Body</span>
                        <span class="text-gray-400">25%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-3 rounded-full overflow-hidden border border-white/5">
                        <div class="bg-zinc-700 h-full w-[25%]"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[10px] font-black uppercase mb-2 italic">
                        <span>Corporate Plan</span>
                        <span class="text-gray-600">10%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-3 rounded-full overflow-hidden border border-white/5">
                        <div class="bg-zinc-800 h-full w-[10%]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10 glass-panel p-8 rounded-[3rem] border-dashed border-zinc-800">
        <h3 class="text-[10px] font-black uppercase tracking-[0.3em] mb-6 text-gray-500 italic">Últimos Eventos de Auditoría</h3>
        <div class="space-y-4 font-mono text-[11px]">
            <div class="flex items-center space-x-4 text-cyan-400/80">
                <span class="text-gray-700">[18:30:22]</span>
                <span class="font-black italic">AUTH_SUCCESS:</span>
                <span class="text-gray-400 italic italic">Admin "{{ Auth::user()->name }}" exportó reporte financiero Q1.</span>
            </div>
            <div class="flex items-center space-x-4 text-cyan-400/80">
                <span class="text-gray-700">[17:15:05]</span>
                <span class="font-black italic">DATABASE_UPDATE:</span>
                <span class="text-gray-400 italic italic">Plan "Cyber Pro" actualizado en el nodo central.</span>
            </div>
        </div>
    </div>
@endsection