@extends('layouts.app')

@section('title', 'Lista Clientes')

@section('content')

<div class="bg-white shadow-2xl rounded-2xl w-full max-w-4xl p-8">

    <h2 class="text-2xl font-bold mb-6">Lista de Clientes</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="p-2">ID</th>
                <th class="p-2">Nombre</th>
                <th class="p-2">Correo</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
            <tr class="border-b">
                <td class="p-2">{{ $cliente->id }}</td>
                <td class="p-2">{{ $cliente->nombre }}</td>
                <td class="p-2">{{ $cliente->correo }}</td>
                <td class="p-2">
                    <button onclick="openDeleteModal({{ $cliente->id }})"
                        class="bg-red-600 text-white px-3 py-1 rounded">
                        Eliminar
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

<!-- MODAL -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded-xl shadow-xl">
        <h3 class="text-lg mb-4">¿Seguro que deseas eliminar?</h3>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-red-600 text-white px-4 py-2 rounded">
                Sí, eliminar
            </button>
            <button type="button" onclick="closeModal()"
                class="ml-3 bg-gray-400 px-4 py-2 rounded">
                Cancelar
            </button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openDeleteModal(id) {
    document.getElementById('deleteForm').action = '/clientes/' + id;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
@endsection