@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-in fade-in duration-500">
    
    <div class="space-y-6">
        <div class="bg-zinc-950 border border-cyan-500/20 p-6 rounded-[2.5rem] shadow-2xl">
            <h3 class="text-white font-black italic uppercase text-sm mb-4 tracking-widest">Nueva Entrada Bio</h3>
            <form action="{{ route('admin.atletas.stats.store', $atleta->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-[10px] font-black text-gray-500 uppercase ml-2">Peso Actual (KG)</label>
                    <input type="number" step="0.1" name="peso_kg" required class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white focus:ring-2 focus:ring-cyan-500 outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-500 uppercase ml-2">Altura (Metros - Ej: 1.75)</label>
                    <input type="number" step="0.01" name="altura" required class="w-full bg-zinc-900 border-none rounded-2xl p-4 text-white focus:ring-2 focus:ring-cyan-500 outline-none transition-all">
                </div>
                <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-400 text-black font-black uppercase py-4 rounded-2xl transition-all italic tracking-tighter">
                    Actualizar Bio-Data
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 bg-zinc-950 border border-white/5 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8">
            <i class="fas fa-microchip text-cyan-500/20 text-6xl"></i>
        </div>
        
        <h3 class="text-cyan-500 font-black italic uppercase text-xs mb-8 tracking-[0.3em]">Protocolo de Evolución de Peso</h3>
        
        <div class="h-80">
            <canvas id="weightChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('weightChart').getContext('2d');
    
    // PASAMOS LOS DATOS REALES DE LARAVEL A JS
    const stats = @json($atleta->healthStats);
    const labels = stats.map(s => new Date(s.created_at).toLocaleDateString());
    const dataPeso = stats.map(s => s.peso_kg);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'PESO (KG)',
                data: dataPeso,
                borderColor: '#06b6d4',
                backgroundColor: 'rgba(6, 182, 212, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#06b6d4'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#444' } },
                x: { ticks: { color: '#444' } }
            }
        }
    });
</script>
@endsection