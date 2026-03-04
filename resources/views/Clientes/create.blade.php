@extends('layouts.app')

@section('title', 'Registrar Cliente')

@section('content')

<div class="bg-white shadow-2xl rounded-2xl w-full max-w-lg p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Registrar Cliente
    </h2>

    {{-- Mensaje éxito --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Errores --}}
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('clientes.store') }}" class="space-y-4">
        @csrf

        <input type="text" name="nombre" placeholder="Nombre"
            value="{{ old('nombre') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <input type="number" name="edad" placeholder="Edad"
            value="{{ old('edad') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <input type="number" step="0.01" name="peso" placeholder="Peso (kg)"
            value="{{ old('peso') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <input type="number" step="0.01" name="altura" placeholder="Altura (m)"
            value="{{ old('altura') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <input type="text" name="telefono" placeholder="Teléfono"
            value="{{ old('telefono') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <input type="email" name="correo" placeholder="Correo"
            value="{{ old('correo') }}"
            class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

        <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
            Guardar Cliente
        </button>

    </form>

</div>

@endsection