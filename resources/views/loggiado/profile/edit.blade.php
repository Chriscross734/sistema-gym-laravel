@extends('layouts.atleta')

@section('title', 'Ajustes de Perfil')

@section('content')
{{-- Contenedor principal con el padding de tu main --}}
<div class="max-w-5xl">
    
    {{-- Header de la sección: Mismo estilo que tus textos de usuario --}}
    <div class="mb-10">
        <h1 class="text-2xl font-black italic uppercase tracking-tighter">
            Configuración <span class="text-orange-600">Pro</span>
        </h1>
        <p class="text-[10px] text-orange-500 uppercase tracking-widest font-bold italic">Atleta Elite #{{ Auth::user()->id }}</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Tarjeta Lateral (Avatar): Estilo Sidebar --}}
            <div class="bg-zinc-950 border border-white/5 rounded-2xl p-6 flex flex-col items-center justify-center space-y-4">
                <div class="relative group">
                    <div class="w-32 h-32 bg-zinc-900 border border-white/10 rounded-2xl flex items-center justify-center font-black text-4xl text-orange-500 shadow-lg group-hover:border-orange-600 transition overflow-hidden">
                        <img src="{{ Auth::user()->getAvatarUrl() }}" class="w-full h-full object-cover">
                    </div>
                    {{-- Botón de cambio rápido --}}
                    <label for="avatar-input" class="absolute -bottom-2 -right-2 bg-orange-600 w-8 h-8 rounded-lg flex items-center justify-center cursor-pointer hover:scale-110 transition shadow-lg shadow-orange-900/40">
                        <i class="fas fa-camera text-[12px]"></i>
                        <input type="file" name="avatar" id="avatar-input" class="hidden" onchange="this.form.submit()">
                    </label>
                </div>
                <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Foto de Perfil</p>
            </div>

            {{-- Formulario Principal: Estilo Buscador --}}
            <div class="lg:col-span-2 bg-zinc-950 border border-white/5 rounded-2xl p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Nombre --}}
                    <div class="space-y-2">
                        <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-2">Nombre de Atleta</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                               class="w-full bg-zinc-900 border-none rounded-2xl py-3 px-6 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white transition-all">
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="w-full bg-zinc-900 border-none rounded-2xl py-3 px-6 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white transition-all">
                    </div>

                    <div class="md:col-span-2 border-t border-white/5 my-2 pt-4">
                        <p class="text-xs font-black uppercase italic tracking-tight text-orange-600">Métricas de Rendimiento</p>
                    </div>

                    {{-- Peso --}}
                    <div class="space-y-2">
                        <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-2">Peso (kg)</label>
                        <input type="number" step="0.1" name="peso" value="{{ old('peso', $user->peso) }}" 
                               class="w-full bg-zinc-900 border-none rounded-2xl py-3 px-6 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white transition-all">
                    </div>

                    {{-- Altura --}}
                    <div class="space-y-2">
                        <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-2">Altura (cm)</label>
                        <input type="number" name="altura" value="{{ old('altura', $user->altura) }}" 
                               class="w-full bg-zinc-900 border-none rounded-2xl py-3 px-6 text-sm focus:ring-2 focus:ring-orange-600 outline-none text-white transition-all">
                    </div>
                </div>

                {{-- Botón Guardar: Estilo Dashboard --}}
                <div class="mt-10">
                    <button type="submit" class="bg-orange-600 text-white px-8 py-3 rounded-xl text-sm font-bold shadow-lg shadow-orange-900/40 hover:bg-orange-500 transition group flex items-center space-x-3">
                        <i class="fas fa-save group-hover:scale-110 transition"></i>
                        <span>Guardar Ajustes</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection