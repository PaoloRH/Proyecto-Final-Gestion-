<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General de Estudiantes y Notas Simuladas</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            background-color: #f0f4f8; 
            color: #1e293b !important;
        }
        h1, h2 { 
            text-align: center; 
            margin: 0 0 10px 0; 
            color: #0c4a6e !important; 
        }
        h1 { font-size: 20px; margin-bottom: 15px; }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            table-layout: auto; 
            margin: 20px 0; 
            background-color: #ffffff; 
        }
        th { 
            background-color: #0284c7 !important;
            color: #ffffff !important; 
            border: 1px solid #0ea5e9; 
            padding: 8px 10px; 
            text-align: center;
        }
        td { 
            border: 1px solid #0ea5e9; 
            padding: 8px 10px; 
            text-align: center; 
            color: #000000 !important; 
            background-color: #e0f2fe !important; 
        }
        tr:nth-child(even) td { 
            background-color: #bae6fd !important; 
        }
        .estado-aprobado { color: green !important; font-weight: bold; }
        .estado-reprobado { color: red !important; font-weight: bold; }
        hr { border: 1px dashed #999; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>Reporte General de Estudiantes y Notas Simuladas</h1>

    <!-- LISTADO DE ESTUDIANTES -->
    <h2>Listado de Estudiantes</h2>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>DNI</th>
                <th>Carrera</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $estudiante)
            <tr>
                <td>{{ $estudiante->codigo }}</td>
                <td>{{ $estudiante->nombres }}</td>
                <td>{{ $estudiante->pri_ape }} {{ $estudiante->seg_ape }}</td>
                <td>{{ $estudiante->dni }}</td>
                <td>{{ $estudiante->carrera }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <!-- SIMULACIONES ANÓNIMAS -->
    <h2>Listado de Notas Simuladas (Generalizado)</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Estudiante</th>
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
            @foreach($simulaciones as $index => $nota)
                @php
                    $promedio = $nota['promedio_final'] ?? 0;
                    $estado = $promedio >= 10.5 ? 'APROBADO' : 'REPROBADO';
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>GENERAL</td>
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
</body>
</html>
