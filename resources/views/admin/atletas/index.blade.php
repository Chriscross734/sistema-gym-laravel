@extends('layouts.admin')

@section('title', 'Gestión de Atletas - GymByte Cyber')

@section('content')
    {{-- ALERTAS DE ESTADO --}}
    @if(session('success') || session('error'))
        <div id="status-alert" class="fixed top-6 right-6 z-[100] transform transition-all duration-500">
            <div class="{{ session('success') ? 'border-cyan-500/50 shadow-[0_0_20px_rgba(6,182,212,0.2)]' : 'border-red-500/50 shadow-[0_0_20px_rgba(239,68,68,0.2)]' }} bg-zinc-950 border p-5 rounded-3xl flex items-center space-x-4">
                <div class="{{ session('success') ? 'bg-cyan-500' : 'bg-red-500' }} h-10 w-10 rounded-full flex items-center justify-center text-black shadow-lg">
                    <i class="fas {{ session('success') ? 'fa-check' : 'fa-exclamation' }} font-black"></i>
                </div>
                <div>
                    <p class="{{ session('success') ? 'text-cyan-400' : 'text-red-500' }} text-[10px] font-black uppercase tracking-widest leading-none mb-1">
                        {{ session('success') ? '[LOG_SUCCESS]' : '[SYSTEM_FAILURE]' }}
                    </p>
                    <p class="text-white text-xs font-bold">{{ session('success') ?? session('error') }}</p>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('status-alert');
                if(el) { el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; setTimeout(() => el.remove(), 500); }
            }, 4000);
        </script>
    @endif

    {{-- BOTÓN SUPERIOR --}}
    <div class="flex justify-end mb-6">
        <button onclick="abrirModalNuevo()" class="bg-cyan-600 hover:bg-cyan-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg active:scale-95">
            <i class="fas fa-user-plus mr-2"></i> Nuevo Atleta
        </button>
    </div>

    {{-- TABLA DE ATLETAS --}}
    <div class="bg-zinc-950 border border-white/5 rounded-[32px] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead class="bg-white/[0.02] text-[10px] font-black uppercase text-gray-500 tracking-widest">
                <tr>
                    <th class="px-8 py-5">Atleta</th>
                    <th class="px-6 py-5">Plan</th>
                    <th class="px-6 py-5">Vencimiento</th>
                    <th class="px-8 py-5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5">
                @foreach($atletas as $atleta)
                    <tr class="hover:bg-cyan-500/[0.02] transition-colors group">
                        <td class="px-8 py-5 flex items-center space-x-4">
                            <div class="w-10 h-10 bg-zinc-900 border border-white/10 rounded-xl flex items-center justify-center font-black text-xs text-cyan-500 italic uppercase">
                                {{ substr($atleta->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-200 group-hover:text-cyan-400 transition-colors">{{ $atleta->name }}</p>
                                <p class="text-[10px] text-gray-500 font-medium">{{ $atleta->email }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-[10px] italic text-gray-400 uppercase font-black tracking-tighter">
                            {{ $atleta->atleta->plan_tipo ?? 'Sin Plan' }}
                        </td>
                        <td class="px-6 py-5 font-mono text-xs text-gray-500">
                            {{ $atleta->atleta->vence_el ?? 'N/A' }}
                        </td>
                        <td class="px-8 py-5 text-right flex justify-end space-x-2">
                            {{-- INSPECCIONAR --}}
                            <a href="{{ route('admin.atletas.show', $atleta->id) }}" 
                               class="w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-cyan-400 flex items-center justify-center transition shadow-sm">
                                <i class="fas fa-eye text-[10px]"></i>
                            </a>

                            {{-- EDITAR --}}
                            <button onclick="editarAtleta({{ json_encode($atleta) }})" 
                                    class="w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-yellow-500 flex items-center justify-center transition shadow-sm">
                                <i class="fas fa-edit text-[10px]"></i>
                            </button>

                            {{-- BORRAR --}}
                            <form action="{{ route('admin.atletas.destroy', $atleta->id) }}" method="POST" onsubmit="return confirm('¿ESTÁS SEGURO? Esta acción purgará al atleta de la matriz.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-zinc-900 text-gray-500 hover:text-red-500 flex items-center justify-center transition">
                                    <i class="fas fa-trash text-[10px]"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- MODAL ÚNICO (CREAR / EDITAR) --}}
    <div id="modalAtleta" class="fixed inset-0 bg-black/95 backdrop-blur-md flex items-center justify-center z-50 hidden">
        <div class="bg-zinc-950 border border-cyan-500/30 p-8 rounded-[2.5rem] w-full max-w-lg relative">
            <button onclick="cerrarModal()" class="absolute top-6 right-6 text-gray-500 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
            
            <h2 id="modalTitle" class="text-2xl font-black italic uppercase text-cyan-500 mb-6 tracking-tighter">
                Inicializar <span class="text-white">Atleta</span>
            </h2>
            
            <form id="formAtleta" action="{{ route('admin.atletas.store') }}" method="POST" class="space-y-4">
                @csrf
                <div id="methodContainer"></div> {{-- Espacio para el @method('PUT') dinámico --}}

                <div class="grid grid-cols-2 gap-4">
                    <input type="text" name="name" id="field_name" placeholder="Nombre completo" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                    <input type="email" name="email" id="field_email" placeholder="Correo electrónico" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                
                <input type="password" name="password" id="field_password" placeholder="Contraseña de acceso" required class="w-full bg-zinc-900 border-none rounded-xl p-3 text-sm text-white focus:ring-2 focus:ring-cyan-500 outline-none">
                
                <div class="grid grid-cols-2 gap-4">
                    <select name="plan_tipo" id="field_plan" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                        <option value="standard">Standard Body</option>
                        <option value="cyber_pro">Cyber Pro Elite</option>
                        <option value="business">Enterprise Business</option>
                    </select>
                    <input type="date" name="vence_el" id="field_vence" required class="bg-zinc-900 border-none rounded-xl p-3 text-sm text-gray-400 outline-none">
                </div>
                
                <button type="submit" id="submitBtn" class="w-full bg-cyan-600 hover:bg-cyan-500 text-black font-black uppercase py-4 rounded-2xl transition-all italic tracking-widest mt-4">
                    Sincronizar con Matriz
                </button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalAtleta');
        const form = document.getElementById('formAtleta');
        const methodContainer = document.getElementById('methodContainer');

        function abrirModalNuevo() {
            document.getElementById('modalTitle').innerHTML = 'Inicializar <span class="text-white">Atleta</span>';
            form.action = "{{ route('admin.atletas.store') }}";
            methodContainer.innerHTML = ''; // Limpiamos el método PUT
            form.reset();
            document.getElementById('field_password').required = true;
            document.getElementById('field_password').placeholder = "Contraseña de acceso";
            document.getElementById('submitBtn').innerText = "Sincronizar con Matriz";
            modal.classList.remove('hidden');
        }

        function editarAtleta(user) {
            document.getElementById('modalTitle').innerHTML = 'Actualizar <span class="text-white">Atleta</span>';
            form.action = `/admin/atletas/${user.id}`;
            
            // Inyectamos el método PUT que Laravel requiere para actualizar
            methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Llenamos los campos
            document.getElementById('field_name').value = user.name;
            document.getElementById('field_email').value = user.email;
            document.getElementById('field_password').required = false;
            document.getElementById('field_password').placeholder = "Dejar en blanco para no cambiar";
            
            if(user.atleta) {
                document.getElementById('field_plan').value = user.atleta.plan_tipo;
                document.getElementById('field_vence').value = user.atleta.vence_el;
            }

            document.getElementById('submitBtn').innerText = "Actualizar Registro";
            modal.classList.remove('hidden');
        }

        function cerrarModal() {
            modal.classList.add('hidden');
        }
    </script>
@endsection