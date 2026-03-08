@extends('layouts.admin')

@section('title', 'Gestión de Suscripciones')
@section('header_title', 'Suscripciones y Planes')
@section('header_subtitle', 'Control financiero y precios')

@section('content')
<div class="space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
        @php
            $planesInfo = [
                'standard' => ['nombre' => 'Base', 'desc' => 'Para atletas que inician su camino digital.'],
                'cyber_pro' => ['nombre' => 'Cyber Pro', 'desc' => 'La experiencia completa de alto rendimiento.'],
                'business' => ['nombre' => 'Enterprise', 'desc' => 'Gestión total para equipos y corporativos.']
            ];
        @endphp

        @foreach($planesInfo as $slug => $info)
            @php $isMain = ($slug === 'cyber_pro'); @endphp
            <div class="relative group {{ $isMain ? 'z-10' : 'z-0' }}">
                <div class="{{ $isMain ? 'bg-cyan-600 border-cyan-400 scale-105 shadow-2xl shadow-cyan-900/40' : 'bg-zinc-950 border-white/5 shadow-xl' }} border rounded-[40px] p-8 transition-all duration-500 hover:translate-y-[-10px]">
                    @if($isMain)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-white text-cyan-600 text-[9px] font-black uppercase px-4 py-1 rounded-full tracking-tighter">Most Popular</div>
                    @endif

                    <div class="text-center mb-8">
                        <p class="{{ $isMain ? 'text-cyan-100' : 'text-cyan-500' }} text-4xl font-black italic tracking-tighter mb-2">
                            ${{ number_format($planes[$slug] ?? 0, 0) }}<span class="text-xs {{ $isMain ? 'text-white/60' : 'text-gray-500' }} font-bold italic">/month</span>
                        </p>
                        <h3 class="{{ $isMain ? 'text-white' : 'text-gray-200' }} text-2xl font-black uppercase tracking-tighter">{{ $info['nombre'] }}</h3>
                    </div>

                    <form action="{{ route('admin.subscriptions.updatePrice') }}" method="POST" class="mt-auto space-y-3">
                        @csrf
                        <input type="hidden" name="plan_nombre" value="{{ $slug }}">
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-500">$</span>
                            <input type="number" name="nuevo_precio" step="1" placeholder="0.00" 
                                class="w-full {{ $isMain ? 'bg-white/10 border-white/20 text-white placeholder:text-white/30' : 'bg-zinc-900 border-white/5 text-gray-300' }} border rounded-2xl pl-8 pr-4 py-3 text-xs font-black outline-none">
                        </div>
                        <button type="submit" class="w-full {{ $isMain ? 'bg-white text-cyan-600 hover:bg-cyan-50' : 'bg-cyan-600 text-white hover:bg-cyan-500' }} py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg">
                            Update Price
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-zinc-950 border border-white/5 rounded-[40px] p-10 shadow-2xl">
        <h3 class="text-2xl font-black uppercase italic tracking-tighter mb-10 text-white">Historial de <span class="text-cyan-500 font-black">Transacciones</span></h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-[10px] font-black uppercase text-gray-600 border-b border-white/5">
                    <tr>
                        <th class="pb-6">ID Atleta</th>
                        <th class="pb-6">Monto Inyectado</th>
                        <th class="pb-6">Plan</th>
                        <th class="pb-6 text-right">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @foreach($pagos as $pago)
                    <tr class="border-b border-white/5 group hover:bg-cyan-500/[0.02] transition-colors">
                        <td class="py-6 font-black uppercase italic tracking-tighter text-gray-300">{{ $pago->user->name ?? 'N/A' }}</td>
                        <td class="py-6 font-black text-cyan-400">${{ number_format($pago->monto, 2) }}</td>
                        <td class="py-6 uppercase text-gray-500 italic">{{ $pago->plan_nombre }}</td>
                        <td class="py-6 text-right text-gray-500 font-bold tracking-tighter uppercase">{{ $pago->created_at->format('d M Y - H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection