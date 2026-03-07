@extends('layouts.admin')

@section('title', 'Suscripciones - GymByte Cyber')
@section('header_title', 'Planes de Ingreso')
@section('header_subtitle', 'Gestión de membresías y facturación')

@section('content')
    <style>
        .cyber-card { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(6, 182, 212, 0.1); }
        .glow-cyan { box-shadow: 0 0 20px rgba(6, 182, 212, 0.15); }
    </style>

    <div class="flex justify-end mb-10">
        <button class="bg-zinc-900 text-white border border-white/5 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition active:scale-95 shadow-xl">
            <i class="fas fa-file-invoice-dollar mr-2"></i> Reporte Fiscal
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="cyber-card rounded-[32px] p-8 flex flex-col relative overflow-hidden group hover:border-cyan-500/30 transition-all shadow-2xl">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fas fa-dumbbell text-6xl"></i>
            </div>
            <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-2 italic">Standard</h3>
            <div class="flex items-baseline mb-6">
                <span class="text-4xl font-black italic">$29</span>
                <span class="text-gray-600 text-xs font-bold ml-2 uppercase">/ Mes</span>
            </div>
            <ul class="space-y-4 mb-8 flex-1">
                <li class="flex items-center text-xs text-gray-300 font-medium">
                    <i class="fas fa-check-circle text-cyan-500 mr-3"></i> Acceso 24/7
                </li>
                <li class="flex items-center text-xs text-gray-300 font-medium">
                    <i class="fas fa-check-circle text-cyan-500 mr-3"></i> Área de máquinas
                </li>
                <li class="flex items-center text-xs text-gray-500 font-medium">
                    <i class="fas fa-times-circle mr-3"></i> Sin Entrenador
                </li>
            </ul>
            <button class="w-full bg-zinc-900 border border-white/10 hover:border-cyan-500 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all">Editar Plan</button>
        </div>

        <div class="bg-cyan-600 rounded-[32px] p-8 flex flex-col relative overflow-hidden shadow-2xl glow-cyan group">
            <div class="absolute -top-4 -right-4 bg-white/10 w-24 h-24 rounded-full blur-3xl"></div>
            <div class="absolute top-0 right-0 p-4 text-white/20">
                <i class="fas fa-crown text-5xl"></i>
            </div>
            <h3 class="text-white/80 text-[10px] font-black uppercase tracking-widest mb-2 italic">Cyber Pro</h3>
            <div class="flex items-baseline mb-6 text-white">
                <span class="text-4xl font-black italic">$59</span>
                <span class="text-cyan-200 text-xs font-bold ml-2 uppercase">/ Mes</span>
            </div>
            <ul class="space-y-4 mb-8 flex-1">
                <li class="flex items-center text-xs text-white font-black">
                    <i class="fas fa-check-circle text-white/60 mr-3"></i> Todo el Básico
                </li>
                <li class="flex items-center text-xs text-white font-black">
                    <i class="fas fa-check-circle text-white/60 mr-3"></i> Clases de Boxeo/Yoga
                </li>
                <li class="flex items-center text-xs text-white font-black">
                    <i class="fas fa-check-circle text-white/60 mr-3"></i> App Nutricional AI
                </li>
            </ul>
            <button class="w-full bg-black text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:scale-105 transition-transform shadow-xl">Modificar Precio</button>
        </div>

        <div class="cyber-card rounded-[32px] p-8 flex flex-col relative overflow-hidden group border-dashed border-zinc-800">
            <div class="absolute top-0 right-0 p-4 opacity-5">
                <i class="fas fa-building text-6xl"></i>
            </div>
            <h3 class="text-gray-400 text-[10px] font-black uppercase tracking-widest mb-2 italic">Business</h3>
            <div class="flex items-baseline mb-6">
                <span class="text-4xl font-black italic">$199</span>
                <span class="text-gray-600 text-xs font-bold ml-2 uppercase">/ Mes</span>
            </div>
            <p class="text-[11px] text-gray-500 font-bold mb-8 italic">Especial para equipos de más de 10 personas con acceso grupal y reportes corporativos.</p>
            <button class="w-full mt-auto bg-transparent border border-white/5 text-gray-500 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest cursor-not-allowed italic">Consultar Ventas</button>
        </div>
    </div>

    <div class="bg-zinc-950 border border-white/5 rounded-[40px] p-8 overflow-hidden shadow-2xl">
        <div class="flex justify-between items-center mb-8 px-4">
            <h3 class="font-black uppercase italic tracking-tighter text-xl text-gray-200">Últimos <span class="text-cyan-500">Pagos</span></h3>
            <div class="flex items-center space-x-2 bg-zinc-900 rounded-xl px-4 py-2 border border-white/5 shadow-inner">
                <span class="text-[10px] font-black text-cyan-400 uppercase italic">Ingresos hoy:</span>
                <span class="text-sm font-black text-white">$420.00</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-[10px] font-black uppercase text-gray-600 tracking-widest bg-white/[0.01]">
                    <tr>
                        <th class="px-6 py-4">Transacción ID</th>
                        <th class="px-6 py-4">Atleta</th>
                        <th class="px-6 py-4">Membresía</th>
                        <th class="px-6 py-4">Método</th>
                        <th class="px-6 py-4">Monto</th>
                        <th class="px-6 py-4 text-right">Estado</th>
                    </tr>
                </thead>
                <tbody class="text-sm border-t border-white/5 divide-y divide-white/5">
                    <tr class="hover:bg-cyan-500/[0.02] transition group">
                        <td class="px-6 py-5 font-mono text-[10px] text-gray-600 group-hover:text-gray-400 transition-colors">TX-55421-B</td>
                        <td class="px-6 py-5 font-bold italic group-hover:text-cyan-400 transition-colors">Cros Gonzalez</td>
                        <td class="px-6 py-5 italic text-gray-400">Cyber Pro</td>
                        <td class="px-6 py-5"><i class="fab fa-cc-visa text-lg text-blue-400"></i></td>
                        <td class="px-6 py-5 font-black text-cyan-400">$59.00</td>
                        <td class="px-6 py-5 text-right">
                            <span class="bg-green-500/10 text-green-500 text-[9px] font-black px-3 py-1 rounded-full uppercase italic border border-green-500/20 shadow-[0_0_10px_rgba(34,197,94,0.1)]">Completado</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-cyan-500/[0.02] transition group">
                        <td class="px-6 py-5 font-mono text-[10px] text-gray-600 group-hover:text-gray-400 transition-colors">TX-55420-A</td>
                        <td class="px-6 py-5 font-bold italic group-hover:text-cyan-400 transition-colors">James Septimus</td>
                        <td class="px-6 py-5 italic text-gray-400">Standard</td>
                        <td class="px-6 py-5"><i class="fab fa-cc-mastercard text-lg text-red-400"></i></td>
                        <td class="px-6 py-5 font-black text-cyan-400">$29.00</td>
                        <td class="px-6 py-5 text-right">
                            <span class="bg-yellow-500/10 text-yellow-500 text-[9px] font-black px-3 py-1 rounded-full uppercase italic border border-yellow-500/20 shadow-[0_0_10px_rgba(234,179,8,0.1)]">En Proceso</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection