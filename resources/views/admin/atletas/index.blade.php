@extends('layouts.admin')

@section('title', 'Gestión de Atletas - GymByte Cyber')
@section('header_title', 'Gestión de Atletas')
@section('header_subtitle', 'Base de datos centralizada de usuarios')

@section('content')
    @if(session('success'))
        <div class="relative mb-6 group animate-in fade-in slide-in-from-top-4 duration-500">
            <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
            <div class="relative bg-zinc-950 border border-cyan-500/50 p-4 rounded-2xl flex items-center justify-between shadow-2xl">
                <div class="flex items-center space-x-3">
                    <div class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-500"></span>
                    </div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-cyan-400">
                        <span class="text-white/40 font-mono mr-2">[LOG_SUCCESS]:</span> {{ session('success') }}
                    </p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-gray-600 hover:text-white transition-colors">
                    <i class="fas fa-times text-[10px]"></i>
                </button>
            </div>
        </div>
    @endif

    <div class="flex justify-end mb-6">
        <button onclick="abrirModal('nuevo')" class="bg-cyan-600 hover:bg-cyan-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all shadow-lg shadow-cyan-900/20 active:scale-95">
            <i class="fas fa-user-plus mr-2"></i> Nuevo Atleta
        </button>
    </div>

    <div class="bg-zinc-950 border border-white/5 rounded-[32px] overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white/[0.02] text-[10px] font-black uppercase text-gray-500 tracking-[0.1em]">
                    <tr>
                        <th class="px-8 py-5">Atleta</th>
                        <th class="px-6 py-5">Plan</th>
                        <th class="px-6 py-5">Vencimiento</th>
                        <th class="px-8 py-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-white/5">
                    @forelse($atletas as $atleta)
                        <tr class="hover:bg-cyan-500/[0.02] transition-colors group">
                            <td class="px-8 py-5 flex items-center space-x-4">
                                <div class="w-10 h-10 bg-zinc-900 border border-white/10 rounded-xl flex items-center justify-center font-black text-xs text-cyan-500 italic uppercase">
                                    {{ substr($atleta->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-200 group-hover:text-cyan-400 transition-colors">{{ $atleta->name }}</p>
                                    <p class="text-[10px] text-gray-500 font-medium lowercase">{{ $atleta->email }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-xs italic text-gray-400">
                                {{ $atleta->atleta->plan_tipo ?? 'Sin Plan' }}
                            </td>
                            <td class="px-6 py-5 font-mono text-xs text-gray-500">
                                {{ $atleta->atleta ? $atleta->atleta->vence_el : 'N/A' }}
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.atletas.show', $atleta->id) }}" 
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-fuchsia-500 transition-all shadow-sm">
                                        <i class="fas fa-wave-square text-[10px]"></i>
                                    </a>

                                    <button onclick="abrirModalEditar({{ json_encode($atleta) }}, {{ json_encode($atleta->atleta) }})" 
                                            class="w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-yellow-500 transition shadow-sm">
                                        <i class="fas fa-edit text-[10px]"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.atletas.destroy', $atleta->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Confirmar baja definitiva?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-red-500 transition">
                                            <i class="fas fa-trash text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-8 py-10 text-center text-gray-500 italic uppercase text-[10px]">No hay registros en el sistema.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalAtleta" class="fixed inset-0 bg-black/95 backdrop-blur-md flex items-center justify-center z-50 hidden">
        <div class="bg-zinc-950 border border-cyan-500/30 p-8 rounded-[2.5rem] w-full max-w-lg relative shadow-[0_0_50px_rgba(6,182,212,0.1)]">
            <button onclick="cerrarModal('nuevo')" class="absolute top-6 right-6 text-gray-500 hover:text-white"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-black italic uppercase text-cyan-500 mb-6 tracking-tighter">Inicializar <span class="text-white">Atleta</span></h2>
            
            <form action="{{ route('admin.atletas.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" placeholder="Nombre completo" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                    <input type="email" name="email" placeholder="Correo electrónico" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <input type="password" name="password" placeholder="Contraseña de acceso" required class="w-full bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                
                <div class="grid grid-cols-2 gap-4">
                    <select name="plan_tipo" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                        <option value="" disabled selected>Seleccionar Plan</option>
                        <option value="Standard">Standard Body</option>
                        <option value="Cyber Pro">Cyber Pro Elite</option>
                    </select>
                    <input type="date" name="vence_el" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                </div>
                
                <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-black font-black uppercase py-4 rounded-2xl transition-all italic tracking-widest mt-4">
                    Sincronizar con Matriz
                </button>
            </form>
        </div>
    </div>

    <div id="modalEditar" class="fixed inset-0 bg-black/95 backdrop-blur-md flex items-center justify-center z-50 hidden">
        <div class="bg-zinc-950 border border-yellow-500/30 p-8 rounded-[2.5rem] w-full max-w-lg relative shadow-[0_0_50px_rgba(234,179,8,0.1)]">
            <button onclick="cerrarModal('editar')" class="absolute top-6 right-6 text-gray-500 hover:text-white"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-black italic uppercase text-yellow-500 mb-6 tracking-tighter">Modificar <span class="text-white">Bio-Data</span></h2>
            
            <form id="formEditar" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" id="edit_name" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-yellow-500 outline-none">
                    <input type="email" name="email" id="edit_email" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <select name="plan_tipo" id="edit_plan" class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                        <option value="Standard">Standard Body</option>
                        <option value="Cyber Pro">Cyber Pro Elite</option>
                    </select>
                    <input type="date" name="vence_el" id="edit_vence" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                </div>
                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-500 text-black font-black uppercase py-4 rounded-2xl transition-all italic tracking-widest mt-4">
                    Actualizar Atleta
                </button>
            </form>
        </div>
    </div>

    <script>
        function abrirModal(tipo) {
            if(tipo === 'nuevo') document.getElementById('modalAtleta').classList.remove('hidden');
        }

        function cerrarModal(tipo) {
            if(tipo === 'editar') document.getElementById('modalEditar').classList.add('hidden');
            else document.getElementById('modalAtleta').classList.add('hidden');
        }

        function abrirModalEditar(user, atleta) {
            const form = document.getElementById('formEditar');
            form.action = `/admin/atletas/${user.id}`;

            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            
            if(atleta) {
                document.getElementById('edit_plan').value = atleta.plan_tipo;
                document.getElementById('edit_vence').value = atleta.vence_el;
            }
            document.getElementById('modalEditar').classList.remove('hidden');
        }
    </script>
@endsection