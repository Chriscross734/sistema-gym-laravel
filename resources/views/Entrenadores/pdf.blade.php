<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Entrenadores</title>
    <style>
        body { font-family: Arial; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
        th { background-color: #ccc; }
    </style>
</head>
<body>

<h2>Lista de Entrenadores</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Especialidad</th>
            <th>Teléfono</th>
            <th>Correo</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entrenadores as $entrenador)
        <tr>
            <td>{{ $entrenador->id }}</td>
            <td>{{ $entrenador->nombre }}</td>
            <td>{{ $entrenador->especialidad }}</td>
            <td>{{ $entrenador->telefono }}</td>
            <td>{{ $entrenador->correo }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>