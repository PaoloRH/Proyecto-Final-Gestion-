<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Notas del Estudiante</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            color: #000; 
            background-color: #f0f4f8; 
        }
        h1, h2 { text-align: center; margin: 0 0 10px 0; color: #0c4a6e; }
        h1 { font-size: 20px; margin-bottom: 15px; }
        p { text-align: center; font-weight: bold; color: #0c4a6e; }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            table-layout: auto; 
            margin: 20px 0; 
            background-color: #ffffff; 
        }
        th { 
            background-color: #0ea5e9; 
            color: #ffffff; 
            border: 1px solid #0ea5e9; 
            padding: 8px; 
            text-align: center;
        }
        td { 
            border: 1px solid #0ea5e9; 
            padding: 8px; 
            text-align: center; 
            color: #000000; 
        }
        tr:nth-child(even) { background-color: #e0f2fe; }
        .estado-aprobado { color: green; font-weight: bold; }
        .estado-reprobado { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Reporte de Notas del Estudiante</h1>
    <h2>{{ $estudiante->nombres }} {{ $estudiante->pri_ape }} {{ $estudiante->seg_ape }} ({{ $estudiante->codigo }})</h2>
    <p>DNI: {{ $estudiante->dni }} | Carrera: {{ $estudiante->carrera }}</p>

    @if($estudiante->notas->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Participación</th>
                    <th>Habilidades</th>
                    <th>Asistencia</th>
                    <th>Entregable</th>
                    <th>Examen Final</th>
                    <th>Video Test</th>
                    <th>Evaluación Parcial</th>
                    <th>Promedio Final</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estudiante->notas as $index => $nota)
                    @php
                        $promedio = $nota['promedio_final'] ?? 0;
                        $estado = $promedio >= 10.5 ? 'APROBADO' : 'REPROBADO';
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $nota['participacion'] ?? '—' }}</td>
                        <td>{{ $nota['habilidades'] ?? '—' }}</td>
                        <td>{{ $nota['asistencia'] ?? '—' }}</td>
                        <td>{{ $nota['entregable'] ?? '—' }}</td>
                        <td>{{ $nota['examen_final'] ?? '—' }}</td>
                        <td>{{ $nota['video_test'] ?? '—' }}</td>
                        <td>{{ $nota['evaluacion_parcial'] ?? '—' }}</td>
                        <td>{{ $promedio }}</td>
                        <td class="{{ $estado === 'APROBADO' ? 'estado-aprobado' : 'estado-reprobado' }}">
                            {{ $estado }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay notas registradas para este estudiante.</p>
    @endif
</body>
</html>
