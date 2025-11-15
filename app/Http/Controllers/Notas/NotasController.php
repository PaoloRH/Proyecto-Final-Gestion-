<?php

namespace App\Http\Controllers\Notas;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotasController extends Controller
{
   public function simulacion()
{
    return Inertia::render('Notas/Simulacion', [
        'estudiante' => null // Simulación general
    ]);
}


    public function index()
    {
        $simulaciones = session()->get('simulaciones', []);
        $ultimasSimulaciones = array_slice($simulaciones, -10);

        return Inertia::render('Notas/Index', [
            'notas' => $ultimasSimulaciones,
        ]);
    }

    public function mostrarSimulacion($estudianteId)
{
    $estudiante = Estudiante::findOrFail($estudianteId);

    return Inertia::render('Notas/SimulacionEstudiante', [
        'estudiante' => [
            'id' => $estudiante->id,
            'nombre' => $estudiante->nombres . ' ' . $estudiante->pri_ape,
            'carrera' => $estudiante->carrera,
        ]
    ]);
}


    public function calcularSimulacion(Request $request, $estudianteId = null)
    {
        $data = $request->validate([
            'participacion' => 'required|numeric|min:0|max:20',
            'habilidades' => 'required|numeric|min:0|max:20',
            'asistencia' => 'required|numeric|min:0|max:20',
            'video_test' => 'required|array|min:1',
            'video_test.*' => 'numeric|min:0|max:20',
            'evaluacion_parcial' => 'required|array|min:1',
            'evaluacion_parcial.*' => 'numeric|min:0|max:20',
            'entregable' => 'required|numeric|min:0|max:20',
            'examen_final' => 'required|numeric|min:0|max:20',
        ]);

        $estudiante = $estudianteId ? Estudiante::find($estudianteId) : null;

        $notas = [
            'participacion' => $data['participacion'],
            'habilidades' => $data['habilidades'],
            'asistencia' => $data['asistencia'],
            'video_test' => $data['video_test'],
            'evaluacion_parcial' => $data['evaluacion_parcial'],
            'entregable' => $data['entregable'],
            'examen_final' => $data['examen_final']
        ];

        $pesos = [
            'participacion' => 10,
            'habilidades' => 10,
            'asistencia' => 10,
            'video_test' => 20,
            'evaluacion_parcial' => 20,
            'entregable' => 30,
            'examen_final' => 30
        ];

        $sum_ponderada = 0;
        $sum_pesos = 0;

        foreach ($notas as $modulo => $nota) {
            $promedio = is_array($nota) ? array_sum($nota) / count($nota) : $nota;
            $sum_ponderada += $promedio * $pesos[$modulo];
            $sum_pesos += $pesos[$modulo];
        }

        $promedio_final = round($sum_ponderada / $sum_pesos, 2);
        $estado = $promedio_final >= 10.5 ? 'APROBADO ✅' : 'REPROBADO ❌';

        // Guardar simulación en sesión (GENERAL o con estudiante)
        $simulaciones = session()->get('simulaciones', []);
        $simulaciones[] = [
            'estudiante_id' => $estudianteId,
            'estudiante' => $estudiante ? $estudiante->nombres . ' ' . $estudiante->pri_ape : "GENERAL",
            'participacion' => $data['participacion'],
            'habilidades' => $data['habilidades'],
            'asistencia' => $data['asistencia'],
            'video_test' => implode(', ', $data['video_test']),
            'evaluacion_parcial' => implode(', ', $data['evaluacion_parcial']),
            'entregable' => $data['entregable'],
            'examen_final' => $data['examen_final'],
            'promedio_final' => $promedio_final,
            'estado' => $estado,
            'fecha' => now()->format('d/m/Y H:i'),
        ];
        session()->put('simulaciones', $simulaciones);

        // Respuesta AJAX (fetch / axios)
        if ($request->wantsJson()) {
            return response()->json([
                "resultado" => [
                    "estudiante" => $estudiante ? $estudiante->nombres . ' ' . $estudiante->pri_ape : "GENERAL",
                    "carrera" => $estudiante ? $estudiante->carrera : null,
                    "promedio_final" => $promedio_final,
                    "estado" => $estado,
                ]
            ]);
        }

        // Respuesta Inertia (vista directa)
        return Inertia::render('Notas/Simulacion', [
            'estudiante' => $estudiante ? [
                'id' => $estudiante->id,
                'nombre' => $estudiante->nombres . ' ' . $estudiante->pri_ape,
                'carrera' => $estudiante->carrera,
            ] : null,
            'resultado' => [
                'promedio_final' => $promedio_final,
                'estado' => $estado,
            ]
        ]);
    }

    public function obtenerSimulacionesPorEstudiante($estudianteId)
    {
        $simulaciones = session()->get('simulaciones', []);
        $simulacionesEstudiante = array_filter($simulaciones, fn($s) => $s['estudiante_id'] == $estudianteId);

        return Inertia::render('Notas/SimulacionEstudiante', [
            'simulaciones' => array_values($simulacionesEstudiante),
        ]);
    }
}
