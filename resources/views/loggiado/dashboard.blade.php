@extends('layouts.atleta')

@section('title', 'Dashboard')

@section('content')
    {{-- BANNER DE BIENVENIDA DINÁMICO --}}
    <div class="bg-orange-600 rounded-[32px] p-10 mb-8 relative overflow-hidden shadow-2xl shadow-orange-900/20">
        <div class="relative z-10 max-w-2xl">
            <h1 class="text-5xl font-black uppercase italic tracking-tighter leading-none text-white">
                ¡HOLA, {{ strtoupper(explode(' ', $user->name)[0]) }}!
            </h1>
            <p class="mt-4 text-white/90 font-medium text-sm">
                @if($caloriasRestantes > 0)
                    Te faltan <span class="font-black text-black">{{ number_format($caloriasRestantes) }} kcal</span> para completar tu carga de hoy. ¡Mantén el ritmo!
                @else
                    <span class="font-black text-black italic text-lg uppercase">¡Meta alcanzada!</span> Has completado tu combustible del día.
                @endif
            </p>
            
            <button class="mt-8 bg-black text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center gap-3 hover:scale-105 transition active:scale-95 shadow-xl">
                <i class="fas fa-qrcode"></i> MOSTRAR PASE DE ACCESO
            </button>
        </div>
        {{-- Rayo decorativo de fondo --}}
        <i class="fas fa-bolt absolute right-10 top-1/2 -translate-y-1/2 text-white/10 text-[180px] -rotate-12"></i>
    </div>

    {{-- GRID DE ESTADÍSTICAS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Consumo Real (Esfuerzo) --}}
        <div class="bg-zinc-950/50 border border-white/5 p-8 rounded-[32px] hover:border-orange-600/30 transition duration-500 group">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-orange-600/10 rounded-xl flex items-center justify-center text-orange-600 text-sm group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <i class="fas fa-fire"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Energía Cargada</span>
            </div>
            <p class="text-3xl font-black italic text-white">{{ number_format($esfuerzoDiario) }} <span class="text-xs uppercase text-gray-600">kcal</span></p>
            <p class="text-[9px] text-gray-600 font-bold uppercase mt-2 italic">Hoy has consumido el {{ round($porcentajeConsumido) }}%</p>
        </div>

        {{-- Hidratación (Widget Interactivo) --}}
        <div class="bg-zinc-950/50 border border-white/5 p-8 rounded-[32px] hover:border-blue-600/30 transition duration-500 group relative overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-600/10 rounded-xl flex items-center justify-center text-blue-500 text-sm group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fas fa-tint"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Hidratación</span>
                </div>
                <span class="text-[9px] font-black text-blue-500 bg-blue-500/10 px-2 py-1 rounded-lg italic">OBJETIVO: 3L</span>
            </div>

            <div class="flex items-baseline gap-2">
                <p class="text-3xl font-black italic text-white" id="water-count">{{ number_format($hidratacion, 1) }}</p>
                <span class="text-xs uppercase text-gray-600 font-bold italic">litros</span>
            </div>

            {{-- Barra de progreso azul --}}
            <div class="mt-4 h-1.5 w-full bg-zinc-900 rounded-full overflow-hidden">
                <div id="water-bar" class="h-full bg-blue-600 rounded-full transition-all duration-1000 shadow-[0_0_15px_#2563eb]" 
                     style="width: {{ min(($hidratacion / 3) * 100, 100) }}%"></div>
            </div>

            {{-- Botones de acción rápida --}}
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" onclick="addWater(0.25)" class="bg-zinc-900 hover:bg-blue-600 text-white py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all active:scale-95 border border-white/5 shadow-lg">
                    + 250ml
                </button>
                <button type="button" onclick="addWater(0.50)" class="bg-zinc-900 hover:bg-blue-600 text-white py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition-all active:scale-95 border border-white/5 shadow-lg">
                    + 500ml
                </button>
            </div>
        </div>

        {{-- Combustible Restante (Dinámico) --}}
        <div class="bg-zinc-950/50 border border-white/5 p-8 rounded-[32px] hover:border-orange-600/30 transition duration-500 relative overflow-hidden group">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-zinc-900 rounded-xl flex items-center justify-center text-orange-600 text-sm group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <i class="fas fa-battery-half"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Pendiente</span>
            </div>
            <div class="flex items-baseline gap-2">
                <p class="text-3xl font-black italic text-orange-600">{{ number_format($caloriasRestantes) }}</p>
                <span class="text-xs uppercase text-gray-600 font-bold italic">kcal</span>
            </div>
            
            <div class="mt-4 h-1.5 w-full bg-zinc-900 rounded-full overflow-hidden">
                <div class="h-full bg-orange-600 rounded-full transition-all duration-1000 shadow-[0_0_10px_#ea580c]" 
                     style="width: {{ $porcentajeConsumido }}%"></div>
            </div>
        </div>
    </div>

    {{-- GRÁFICA DE FRECUENCIA --}}
    <div class="bg-zinc-950/50 border border-white/5 p-10 rounded-[40px] shadow-xl">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-xl font-black uppercase italic tracking-tighter text-white">Frecuencia de Entrenamiento</h2>
                <p class="text-[9px] text-orange-500 font-black uppercase tracking-widest mt-1">Rendimiento Semanal</p>
            </div>
            <span class="text-[10px] text-gray-600 font-black uppercase tracking-widest">Últimos 7 días</span>
        </div>

        <div class="flex items-end justify-between h-56 gap-4">
            @php $dias = ['LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB', 'DOM']; @endphp
            @foreach($frecuencia as $index => $valor)
                <div class="flex-1 flex flex-col items-center gap-4">
                    <div class="w-full bg-zinc-900/50 rounded-2xl relative group transition-all duration-500 hover:bg-zinc-800 border border-white/5" style="height: 180px">
                        <div class="absolute bottom-0 left-0 right-0 bg-orange-600 rounded-2xl transition-all duration-700 shadow-[0_0_20px_rgba(234,88,12,0.3)] group-hover:bg-orange-500" 
                             style="height: {{ $valor }}%">
                            <div class="opacity-0 group-hover:opacity-100 absolute -top-10 left-1/2 -translate-x-1/2 bg-white text-black text-[9px] font-black py-1 px-2 rounded transition shadow-xl">
                                {{ $valor }}%
                            </div>
                        </div>
                    </div>
                    <span class="text-[9px] font-black text-gray-600 uppercase tracking-tighter">{{ $dias[$index] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- SECCIÓN DE ACCESO RÁPIDO --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-zinc-950 border border-white/5 p-6 rounded-3xl flex items-center justify-between group cursor-pointer hover:bg-zinc-900 transition">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-zinc-900 rounded-2xl flex items-center justify-center text-orange-600 group-hover:scale-110 transition">
                    <i class="fas fa-dumbbell text-xl"></i>
                </div>
                <div>
                    <h4 class="text-sm font-black uppercase italic">Rutina de Hoy</h4>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Pecho y Tríceps • 60 min</p>
                </div>
            </div>
            <i class="fas fa-chevron-right text-gray-700 group-hover:text-orange-600 transition"></i>
        </div>

        <div class="bg-zinc-950 border border-white/5 p-6 rounded-3xl flex items-center justify-between group cursor-pointer hover:bg-zinc-900 transition">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-zinc-900 rounded-2xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition">
                    <i class="fas fa-utensils text-xl"></i>
                </div>
                <div>
                    <h4 class="text-sm font-black uppercase italic">Siguiente Comida</h4>
                    <p class="text-[10px] text-gray-500 font-bold uppercase">Post-Entreno • 450 kcal</p>
                </div>
            </div>
            <i class="fas fa-chevron-right text-gray-700 group-hover:text-blue-500 transition"></i>
        </div>
    </div>

    {{-- LÓGICA AJAX PARA HIDRATACIÓN --}}
    <script>
    function addWater(cantidad) {
    const countLabel = document.getElementById('water-count');
    const barElement = document.getElementById('water-bar');

    fetch('{{ route("atleta.hidratacion") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ cantidad: cantidad })
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw data; // Si el servidor manda error, saltamos al catch
        return data;
    })
    .then(data => {
        // Verificamos que la propiedad existe antes de usarla
        if (data.nueva_cantidad !== undefined) {
            countLabel.innerText = data.nueva_cantidad;
            barElement.style.width = data.porcentaje + '%';
            
            // Animación
            countLabel.classList.add('text-blue-400', 'scale-110');
            setTimeout(() => countLabel.classList.remove('text-blue-400', 'scale-110'), 300);
        } else {
            console.error("Propiedad nueva_cantidad no encontrada en:", data);
        }
    })
    .catch(error => {
        console.error('Error detallado:', error);
        alert('Error: ' + (error.error || 'Problema de conexión'));
    });
}
    </script>
@endsection