<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Analizador de Vocales</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 600px;
            max-width: 95%;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: none;
            font-size: 16px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #4e73df;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #2e59d9;
        }

        .error {
            margin-top: 15px;
            padding: 10px;
            background: #f8d7da;
            color: #842029;
            border-radius: 8px;
        }

        .results {
            margin-top: 25px;
        }

        .metrics {
            margin-bottom: 15px;
        }

        .highlight {
            font-weight: bold;
            color: #1cc88a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background: #4e73df;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f2f2f2;
        }

        .no-vowels {
            padding: 10px;
            background: #fff3cd;
            color: #856404;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card">

    <h1>🔤 Analizador de Texto</h1>

    <form method="POST" action="{{ route('analizador.analizar') }}">
        @csrf
        <textarea name="texto" rows="4" placeholder="Escribe aquí tu texto...">{{ old('texto') }}</textarea>
        <button type="submit">Analizar Texto</button>
    </form>

    @if ($errors->any())
        <div class="error">
            El campo texto es obligatorio.
        </div>
    @endif

    @if (isset($totalVocales))
        <div class="results">

            @if ($totalVocales == 0)
                <div class="no-vowels">
                    No se encontraron vocales en el texto.
                </div>
            @else

                <div class="metrics">
                    <p>Total de vocales: <span class="highlight">{{ $totalVocales }}</span></p>
                    <p>Total de caracteres (sin espacios): <span class="highlight">{{ $totalCaracteres }}</span></p>
                    <p>Vocal más utilizada: <span class="highlight">{{ $vocalMasUsada }}</span></p>
                </div>

                <table>
                    <tr>
                        <th>Vocal</th>
                        <th>Cantidad</th>
                        <th>Porcentaje (%)</th>
                    </tr>
                    @foreach ($vocales as $vocal => $cantidad)
                        <tr>
                            <td>{{ strtoupper($vocal) }}</td>
                            <td>{{ $cantidad }}</td>
                            <td>{{ $porcentajes[$vocal] ?? 0 }}%</td>
                        </tr>
                    @endforeach
                </table>

            @endif

        </div>
    @endif

</div>

</body>
</html>