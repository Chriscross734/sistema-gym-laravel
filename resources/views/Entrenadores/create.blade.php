@extends('layouts.app')

@section('title', 'Registrar Entrenador')

@section('content')

<div class="bg-white shadow-2xl rounded-2xl w-full max-w-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Registrar Entrenador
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

    <form method="POST" action="{{ route('entrenadores.store') }}" class="space-y-4">
        @csrf

        <input type="text" name="nombre" placeholder="Nombre"
            value="{{ old('nombre') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="text" name="especialidad" placeholder="Especialidad"
            value="{{ old('especialidad') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="number" name="experiencia" placeholder="Años de experiencia"
            value="{{ old('experiencia') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="text" name="telefono" placeholder="Teléfono"
            value="{{ old('telefono') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <input type="email" name="correo" placeholder="Correo"
            value="{{ old('correo') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-700 outline-none">

        <button type="submit"
            class="w-full bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition">
            Guardar Entrenador
        </button>

    </form>

</div>

@endsection