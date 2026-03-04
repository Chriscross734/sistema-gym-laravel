@extends('layouts.app')

@section('title', 'Editar Entrenador')

@section('content')

<div class="bg-white shadow-2xl rounded-2xl w-full max-w-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Editar Entrenador
    </h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('entrenadores.update', $entrenador->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="nombre" value="{{ old('nombre', $entrenador->nombre) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="text" name="especialidad" value="{{ old('especialidad', $entrenador->especialidad) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="number" name="experiencia" value="{{ old('experiencia', $entrenador->experiencia) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="text" name="telefono" value="{{ old('telefono', $entrenador->telefono) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="email" name="correo" value="{{ old('correo', $entrenador->correo) }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <button type="submit"
            class="w-full bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition">
            Actualizar Entrenador
        </button>

    </form>

</div>

@endsection