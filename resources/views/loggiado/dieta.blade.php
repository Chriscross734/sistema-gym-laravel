@extends('layouts.atleta')

@section('title', 'Plan de Nutrición')

@section('content')
{{-- Manejador de estados de Alpine.js --}}
<div x-data="{ openModal: false, openMetas: false }">
    
    {{-- ALERTAS DE ÉXITO --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
             class="fixed top-10 right-10 z-[100] bg-orange-600 text-white px-6 py-4 rounded-2xl font-black uppercase italic tracking-widest shadow-2xl flex items-center gap-3 border border-white/20">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ENCABEZADO DE SECCIÓN --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black uppercase tracking-tighter italic">Nutrición <span class="text-orange-600">Inteligente</span></h1>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] mt-1">
                @if(auth()->user()->perfilFitness)
                    OBJETIVO: {{ strtoupper(auth()->user()->perfilFitness->objetivo) }} / {{ number_format(auth()->user()->perfilFitness->calorias_diarias) }} kcal diarias
                @else
                    <span class="text-orange-500/50 italic">Configura tus metas para calcular calorías</span>
                @endif
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            <button @click="openMetas = true" class="bg-zinc-950 border border-white/10 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:border-orange-600 hover:text-orange-600 transition active:scale-95">
                <i class="fas fa-chart-line mr-2"></i> Metas
            </button>
            <button @click="openModal = true" class="bg-orange-600 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-orange-900/20 hover:bg-orange-500 transition active:scale-95">
                <i class="fas fa-plus mr-2"></i> Agregar Comida
            </button>
        </div>
    </div>

    {{-- SECCIÓN 1: RESUMEN NUTRICIONAL & DONA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10 items-center bg-zinc-950 p-8 rounded-[40px] border border-white/5">
        
        @php
            $calProt = ($macros['Proteínas']['actual'] ?? 0) * 4;
            $calCarb = ($macros['Carbohidratos']['actual'] ?? 0) * 4;
            $calGras = ($macros['Grasas']['actual'] ?? 0) * 9;
            $totalCalConsumidas = $calProt + $calCarb + $calGras;
            $metaCalorica = auth()->user()->perfilFitness->calorias_diarias ?? 2000;
            
            $exceso = $totalCalConsumidas > $metaCalorica;
            $kcalDiferencia = abs($metaCalorica - $totalCalConsumidas);

            $porcProt = $totalCalConsumidas > 0 ? ($calProt / $totalCalConsumidas) * 100 : 0;
            $porcCarb = $totalCalConsumidas > 0 ? ($calCarb / $totalCalConsumidas) * 100 : 0;
            $porcGras = $totalCalConsumidas > 0 ? ($calGras / $totalCalConsumidas) * 100 : 0;
        @endphp

        <div class="flex flex-col items-center justify-center gap-4">
            <p class="text-[9px] text-gray-500 uppercase font-black tracking-[0.2em] mb-2">Distribución Calórica</p>
            <div class="relative w-44 h-44 rounded-full flex items-center justify-center {{ $exceso ? 'animate-pulse' : '' }}"
                 style="background: {{ $exceso ? 'conic-gradient(#dc2626 0% 100%)' : 'conic-gradient(#ea580c 0% '.$porcProt.'%, #3b82f6 '.$porcProt.'% '.($porcProt + $porcCarb).'%, #eab308 '.($porcProt + $porcCarb).'% 100%)' }}">
                <div class="absolute inset-4 bg-zinc-950 rounded-full flex flex-col items-center justify-center border {{ $exceso ? 'border-red-600/50' : 'border-white/5' }} shadow-inner">
                    <p class="text-3xl font-black italic {{ $exceso ? 'text-red-500' : 'text-white' }} leading-none">{{ number_format($totalCalConsumidas) }}</p>
                    <p class="text-[8px] text-gray-500 uppercase font-black mt-1">kcal hoy</p>
                </div>
            </div>
            <div class="flex gap-4 text-[8px] font-black uppercase tracking-widest mt-2">
                @if($exceso)
                    <span class="text-red-600 animate-bounce"><i class="fas fa-exclamation-triangle mr-1"></i> EXCESO DETECTADO</span>
                @else
                    <span class="text-orange-600">● Prot</span>
                    <span class="text-blue-500">● Carb</span>
                    <span class="text-yellow-500">● Gras</span>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($macros as $nombre => $info)
            <div class="bg-zinc-900 p-5 rounded-3xl border border-white/5 relative overflow-hidden group">
                <p class="text-[9px] text-gray-500 uppercase font-black tracking-widest mb-2">{{ $nombre }}</p>
                <div class="flex items-end justify-between">
                    <p class="text-xl font-black italic">{{ $info['actual'] }}g <span class="text-[10px] text-zinc-600 not-italic">/ {{ $info['meta'] }}g</span></p>
                    <span class="text-{{ $info['porc'] > 100 ? 'red' : explode('-', $info['color'])[0] }}-500 text-[10px] font-black">
                        {{ number_format($info['porc']) }}%
                    </span>
                </div>
                <div class="w-full bg-zinc-800 h-1.5 rounded-full mt-3 overflow-hidden">
                    <div class="bg-{{ $info['porc'] > 100 ? 'red-600' : $info['color'] }} h-1.5 rounded-full transition-all duration-1000" style="width: {{ min(100, $info['porc']) }}%"></div>
                </div>
            </div>
            @endforeach

            <div class="{{ $exceso ? 'bg-red-600' : 'bg-orange-600' }} p-5 rounded-3xl shadow-xl relative overflow-hidden group transition-colors duration-500">
                <i class="fas {{ $exceso ? 'fa-skull-crossbones' : 'fa-fire' }} absolute -right-2 -bottom-2 text-white/10 text-5xl"></i>
                <p class="text-[9px] text-black uppercase font-black tracking-widest mb-1 italic">
                    {{ $exceso ? 'Excedido por' : 'Faltan hoy' }}
                </p>
                <p class="text-2xl font-black text-white italic">
                    {{ number_format($kcalDiferencia) }} <span class="text-xs uppercase">kcal</span>
                </p>
                <p class="text-[8px] text-white/80 font-black uppercase mt-3 tracking-tighter">
                    {{ $exceso ? 'HAS SUPERADO TU LÍMITE' : ($kcalRestantes <= 0 ? '¡META ALCANZADA!' : 'SIGUE ASÍ, ATLETA') }}
                </p>
            </div>
        </div>
    </div>

    {{-- SECCIÓN 2: GRÁFICA SEMANAL --}}
    <div class="bg-zinc-950 border border-white/5 rounded-[40px] p-8 mb-10 shadow-2xl">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h3 class="text-xl font-black uppercase italic tracking-tighter">Rendimiento <span class="text-orange-600">Semanal</span></h3>
                <p class="text-[9px] text-gray-500 font-black uppercase tracking-[0.2em] mt-1">Consumo vs Meta</p>
            </div>
            <i class="fas fa-chart-bar text-zinc-800 text-2xl"></i>
        </div>

        <div class="flex items-end justify-between h-40 gap-2 md:gap-4 px-2">
            @foreach($graficaSemanal as $dato)
                <div class="flex-1 flex flex-col items-center group relative">
                    <div class="w-full max-w-[35px] h-full flex items-end">
                        <div class="w-full {{ $dato['esHoy'] ? ($exceso ? 'bg-red-600' : 'bg-orange-600') : 'bg-zinc-900 border border-white/5' }} rounded-t-xl transition-all duration-700"
                             style="height: {{ max(10, min(100, $dato['porcentaje'])) }}%">
                        </div>
                    </div>
                    <span class="mt-4 text-[9px] font-black uppercase tracking-widest {{ $dato['esHoy'] ? 'text-orange-600' : 'text-gray-600' }}">
                        {{ $dato['dia'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- LISTA DE COMIDAS --}}
    <div class="space-y-4">
        @forelse($comidasHoy as $comida)
            @php
                $horaPartes = explode(' ', $comida->hora);
            @endphp
            <div class="bg-zinc-950 border {{ $comida->completado ? 'border-orange-600/30' : 'border-white/5' }} p-6 rounded-[32px] flex items-center gap-6 group transition-all">
                <div class="w-16 h-16 {{ $comida->completado ? 'bg-orange-600 text-black' : 'bg-zinc-900 text-orange-600' }} rounded-2xl flex flex-col items-center justify-center border border-white/5">
                    <span class="font-black text-lg italic leading-none">{{ $horaPartes[0] }}</span>
                    <span class="text-[8px] uppercase font-black">{{ $horaPartes[1] ?? 'AM' }}</span>
                </div>
                <div class="flex-1">
                    <span class="text-[8px] {{ $comida->completado ? 'bg-orange-600/10 text-orange-500' : 'bg-zinc-800 text-gray-500' }} px-2 py-0.5 rounded-lg font-black uppercase">{{ $comida->tipo }}</span>
                    <h3 class="text-base font-black uppercase italic {{ $comida->completado ? 'text-white' : 'text-gray-400' }}">{{ $comida->nombre }}</h3>
                </div>
                <div class="text-right flex items-center gap-4">
                    <p class="text-lg font-black italic">{{ $comida->calorias }} <span class="text-[9px] text-gray-600 not-italic uppercase">kcal</span></p>
                    @if(!$comida->completado)
                        <form action="{{ route('comida.completar', $comida->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="bg-zinc-900 text-white px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-orange-600 transition-all border border-white/5">Registrar</button>
                        </form>
                    @else
                        <i class="fas fa-check-circle text-orange-600 text-lg"></i>
                    @endif
                    <form action="{{ route('comida.destroy', $comida->id) }}" method="POST" onsubmit="return confirm('¿Borrar registro?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-zinc-800 hover:text-red-600 ml-2"><i class="fas fa-trash-alt text-xs"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-zinc-950 rounded-[40px] border border-dashed border-white/10">
                <p class="text-gray-600 font-black uppercase italic text-xs">No hay comidas hoy</p>
            </div>
        @endforelse
    </div>

    {{-- MODAL 1: AGREGAR COMIDA CON BUSCADOR --}}
    <div x-show="openModal" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm">
        <div @click.away="openModal = false" 
             x-data="{ 
                search: '', 
                alimentos: {{ \App\Models\Alimento::all() }}, 
                selectedAlimento: null, 
                cantidad: 100,
                nombreManual: '',
                get filteredAlimentos() { 
                    return this.alimentos.filter(a => a.nombre.toLowerCase().includes(this.search.toLowerCase())) 
                }
             }" 
             class="bg-zinc-950 border border-white/10 w-full max-w-xl rounded-[40px] p-8 shadow-2xl relative">
            
            <h2 class="text-2xl font-black uppercase italic tracking-tighter mb-6 text-white text-center">Añadir <span class="text-orange-600">Alimento</span></h2>
            
            <form action="{{ route('comida.store') }}" method="POST" class="grid grid-cols-2 gap-4">
                @csrf
                
                {{-- BUSCADOR INTELIGENTE --}}
                <div class="col-span-2 relative">
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Buscar en base de datos</label>
                    <input type="text" x-model="search" placeholder="Pollo, Arroz, Avena..." 
                           class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600">
                    
                    <div x-show="search.length > 1 && !selectedAlimento" class="absolute z-[70] w-full bg-zinc-900 border border-white/10 rounded-2xl mt-1 max-h-40 overflow-y-auto shadow-2xl">
                        <template x-for="alimento in filteredAlimentos" :key="alimento.id">
                            <div @click="selectedAlimento = alimento; nombreManual = alimento.nombre; search = ''" 
                                 class="p-4 hover:bg-orange-600 cursor-pointer text-white text-[10px] font-black uppercase border-b border-white/5 transition-colors">
                                <span x-text="alimento.nombre"></span>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- CAMPO NOMBRE (AUTOCOMPLETADO O MANUAL) --}}
                <div class="col-span-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Nombre del platillo</label>
                    <input type="text" name="nombre" x-model="nombreManual" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>

                {{-- CALCULADORA DE GRAMOS (SOLO SI HAY ALIMENTO SELECCIONADO) --}}
                <template x-if="selectedAlimento">
                    <div class="col-span-2 bg-orange-600/10 border border-orange-600/30 rounded-3xl p-4 mb-2">
                        <div class="flex items-center justify-between gap-4">
                            <div class="w-1/2">
                                <label class="text-[9px] font-black text-orange-500 uppercase">Cantidad (gramos)</label>
                                <input type="number" x-model="cantidad" class="w-full bg-zinc-950 border-none rounded-xl p-2 text-white text-sm font-black">
                            </div>
                            <div class="w-1/2 text-right">
                                <p class="text-white text-[10px] font-black uppercase italic">Basado en <span x-text="selectedAlimento.nombre"></span></p>
                                <button type="button" @click="selectedAlimento = null; cantidad = 100" class="text-orange-500 text-[8px] font-black uppercase underline">Limpiar selección</button>
                            </div>
                        </div>
                    </div>
                </template>

                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Tipo</label>
                    <select name="tipo" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600">
                        <option value="Desayuno">Desayuno</option>
                        <option value="Almuerzo">Almuerzo</option>
                        <option value="Cena">Cena</option>
                        <option value="Snack">Snack</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Hora</label>
                    <input type="text" name="hora" placeholder="08:00 AM" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>

                {{-- MACROS (AUTO-CALCULADOS SI selectedAlimento EXISTE) --}}
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Calorías</label>
                    <input type="number" name="calorias" :value="selectedAlimento ? Math.round((selectedAlimento.calorias / 100) * cantidad) : ''" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Proteína (g)</label>
                    <input type="number" name="proteinas" :value="selectedAlimento ? Math.round((selectedAlimento.proteinas / 100) * cantidad) : ''" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Carbos (g)</label>
                    <input type="number" name="carbos" :value="selectedAlimento ? Math.round((selectedAlimento.carbos / 100) * cantidad) : ''" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Grasas (g)</label>
                    <input type="number" name="grasas" :value="selectedAlimento ? Math.round((selectedAlimento.grasas / 100) * cantidad) : ''" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold focus:ring-2 focus:ring-orange-600" required>
                </div>

                <button type="submit" class="col-span-2 bg-orange-600 text-white font-black uppercase italic tracking-widest p-5 rounded-3xl hover:bg-orange-500 transition mt-4 shadow-lg shadow-orange-900/40">
                    Registrar Comida
                </button>
            </form>
        </div>
    </div>

    {{-- MODAL 2: METAS --}}
    <div x-show="openMetas" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm">
        <div @click.away="openMetas = false" class="bg-zinc-950 border border-white/10 w-full max-w-xl rounded-[40px] p-8 shadow-2xl relative text-center">
            <h2 class="text-2xl font-black uppercase italic tracking-tighter mb-8 text-white">Configurar <span class="text-orange-600">Metas</span></h2>
            <form action="{{ route('metas.update') }}" method="POST" class="grid grid-cols-2 gap-6">
                @csrf
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Peso Actual (kg)</label>
                    <input type="number" step="0.1" name="peso_actual" value="{{ auth()->user()->perfilFitness->peso_actual ?? '' }}" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-500 mb-2 block ml-2">Objetivo</label>
                    <select name="objetivo" class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white text-xs font-bold uppercase">
                        <option value="perder">Déficit</option>
                        <option value="mantener">Mantenimiento</option>
                        <option value="ganar">Superávit</option>
                    </select>
                </div>
                <button type="submit" class="col-span-2 bg-white text-black font-black uppercase italic p-5 rounded-3xl hover:bg-orange-600 hover:text-white transition">Actualizar Metas</button>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection