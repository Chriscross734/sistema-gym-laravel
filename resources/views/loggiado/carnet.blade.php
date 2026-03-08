@extends('layouts.atleta')

@section('title', 'Mi Carnet Digital')

@section('content')
    <div class="flex items-center justify-center py-6 relative overflow-hidden min-h-[80vh]">
        
        <div class="absolute top-[-10%] right-[-10%] w-[30rem] h-[30rem] bg-orange-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[20rem] h-[20rem] bg-orange-900/10 rounded-full blur-[100px]"></div>

        <div class="relative w-full max-w-sm">
            <div class="relative bg-white/[0.03] backdrop-blur-2xl border border-white/10 rounded-[3rem] shadow-2xl p-8 flex flex-col items-center">
                
                <div class="mb-6">
                    <span class="text-[9px] bg-orange-600 text-white px-4 py-1.5 rounded-full font-black uppercase tracking-[0.2em] shadow-lg shadow-orange-900/40">
                        {{ $user->atleta->plan_tipo ?? 'Atleta Pro' }}
                    </span>
                </div>

                <h1 class="text-3xl font-black text-white italic tracking-tighter uppercase mb-2">
                    Gym<span class="text-orange-600">Byte</span> Access
                </h1>
                
                <p class="text-xs text-gray-400 font-medium mb-8 text-center px-6 leading-relaxed">
                    {{ explode(' ', $user->name)[0] }}, escanea tu código para autorizar tu entrenamiento de hoy.
                </p>

                <div class="relative group">
                    <div class="absolute -inset-2 bg-orange-600 rounded-[2.5rem] blur opacity-10 group-hover:opacity-30 transition duration-500"></div>
                    <div class="relative bg-white p-6 rounded-[2rem] shadow-2xl">
                        <div class="w-44 h-44 flex items-center justify-center overflow-hidden">
                            {!! $qrCode !!}
                        </div>
                    </div>
                </div>

                <div class="w-full mt-10 space-y-4">
                    <div class="text-center">
                        <h2 class="text-xl font-bold text-white uppercase tracking-tight">{{ $user->name }}</h2>
                        <p class="text-[10px] text-orange-500 font-black uppercase tracking-[0.3em] mt-1">Miembro Activo</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-4 border-t border-white/5">
                        <div class="bg-white/[0.05] p-3 rounded-2xl border border-white/5 text-center">
                            <p class="text-[7px] text-gray-500 uppercase font-black mb-1">ID Atleta</p>
                            <p class="text-xs text-gray-200 font-mono font-bold">#{{ $user->atleta->codigo_qr ?? 'GB-'.$user->id }}</p>
                        </div>
                        <div class="bg-white/[0.05] p-3 rounded-2xl border border-white/5 text-center">
                            <p class="text-[7px] text-gray-500 uppercase font-black mb-1">Expira</p>
                            <p class="text-xs text-orange-500 font-bold">
                                {{ $user->atleta->vence_el ? \Carbon\Carbon::parse($user->atleta->vence_el)->format('d/m/y') : '08/04/26' }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('dashboard') }}" class="mt-8 group flex items-center space-x-2 text-[10px] text-gray-500 hover:text-white font-black uppercase tracking-widest transition">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform text-[8px]"></i>
                    <span>Volver al Dashboard</span>
                </a>
            </div>
        </div>
    </div>
@endsection