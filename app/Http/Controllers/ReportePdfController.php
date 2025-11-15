<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Collection;

class ReportePdfController extends Controller
{
    /**
     * PDF general: todos los estudiantes con sus notas simuladas.
     */
    public function estudiantes()
    {
        $estudiantes = Estudiante::all();

        if ($estudiantes->isEmpty()) {
            abort(404, 'No hay estudiantes disponibles');
        }

        // Obtener simulaciones de la sesión y limpiar estado
        $simulaciones = collect(Session::get('simulaciones', []))->map(function($nota) {
            $nota['estado'] = ($nota['estado'] ?? 'REPROBADO') === 'APROBADO' ? 'APROBADO' : 'REPROBADO';
            return $nota;
        });

        // Generar PDF general pasando ambos datos
        $pdf = Pdf::loadView('pdf.reporte', compact('estudiantes', 'simulaciones'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('reporte_general.pdf');
    }

    /**
     * PDF individual: notas de un solo estudiante.
     */
    public function estudiante($id)
    {
        $estudiante = Estudiante::findOrFail($id);

        // Filtrar notas solo de este estudiante y limpiar estado
        $simulaciones = collect(Session::get('simulaciones', []));
        $notas = $simulaciones->filter(function ($simulacion) use ($id) {
            return $simulacion['estudiante_id'] == $id;
        })->map(function($nota) {
            $nota['estado'] = ($nota['estado'] ?? 'REPROBADO') === 'APROBADO' ? 'APROBADO' : 'REPROBADO';
            return $nota;
        })->values();

        $estudiante->setRelation('notas', $notas);

        // Generar PDF individual con orientación horizontal para mejor lectura
        return Pdf::loadView('pdf.estudiante', compact('estudiante'))
                  ->setPaper('a4', 'landscape')
                  ->stream("reporte_notas_{$estudiante->id}.pdf");
    }
}
