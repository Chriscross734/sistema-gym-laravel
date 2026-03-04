@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')

<div class="bg-white shadow-2xl rounded-2xl w-full max-w-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Editar Cliente
    </h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('clientes.update', $cliente->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="number" name="edad" value="{{ old('edad', $cliente->edad) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="number" step="0.01" name="peso" value="{{ old('peso', $cliente->peso) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="number" step="0.01" name="altura" value="{{ old('altura', $cliente->altura) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="email" name="correo" value="{{ old('correo', $cliente->correo) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <button type="submit"
            class="w-full bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition">
            Actualizar Cliente
        </button>

    </form>

</div>

@endsection