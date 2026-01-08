<?php

namespace App\Http\Controllers;

use App\Models\Periodo;
use App\Models\DocumentoMaestro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PeriodoController extends Controller
{
    public function __construct()
    {
        // Actualizar estados automáticamente al acceder
        $this->middleware(function ($request, $next) {
            Periodo::actualizarEstadosPeriodos();
            return $next($request);
        });
    }

    public function index()
    {
        // 1. GENERAR PERÍODOS AL ENTRAR A LA PÁGINA
        Periodo::generarPeriodosFuturosSiEsNecesario();
        
        // 2. Obtener todos los períodos
        $periodos = Periodo::withCount('documentos')
            ->orderBy('fecha_inicio', 'desc')
            ->get();
        
        // 3. Obtener período actual
        $periodoActual = Periodo::getPeriodoActual();
        
        // 4. Obtener período con subida habilitada
        $periodoSubida = Periodo::getPeriodoSubidaHabilitada();
        
        // 5. Contar total de documentos
        $totalDocumentos = DocumentoMaestro::count();
        
        return view('periodos.index', compact(
            'periodos', 
            'periodoActual', 
            'periodoSubida',
            'totalDocumentos'
        ));
    }

    public function toggleSubida(Periodo $periodo)
    {
        // ✅ Validar que no esté finalizado
        if ($periodo->estado == 'finalizado') {
            return back()->with('error', 'No se puede habilitar/deshabilitar subida en un período finalizado');
        }
        
        // Si se va a habilitar, deshabilitar todos los demás
        if (!$periodo->subida_habilitada) {
            Periodo::where('subida_habilitada', true)->update(['subida_habilitada' => false]);
        }
        
        $periodo->update(['subida_habilitada' => !$periodo->subida_habilitada]);
        
        return back()->with('success', 'Subida ' . ($periodo->subida_habilitada ? 'habilitada' : 'deshabilitada') . ' correctamente');
    }

    public function finalizar(Periodo $periodo)
    {
        try {
            // ✅ Validar que el período no esté ya finalizado
            if ($periodo->estado == 'finalizado') {
                return back()->with('error', 'El período ya está finalizado');
            }
            
            // ✅ Deshabilitar subida si está habilitada
            if ($periodo->subida_habilitada) {
                $periodo->update(['subida_habilitada' => false]);
            }
            
            // ✅ Marcar como finalizado
            $periodo->update(['estado' => 'finalizado']);
            
            Log::info("Período {$periodo->nombre} (ID: {$periodo->id}) finalizado manualmente por usuario");
            
            return back()->with('success', 'Período marcado como finalizado exitosamente');
            
        } catch (\Exception $e) {
            Log::error('Error al finalizar período: ' . $e->getMessage());
            return back()->with('error', 'Error al finalizar el período: ' . $e->getMessage());
        }
    }

    // ✅ NUEVO: Método para reabrir un período finalizado
    public function reabrir(Periodo $periodo)
    {
        try {
            // Solo se puede reabrir si está finalizado
            if ($periodo->estado != 'finalizado') {
                return back()->with('error', 'Solo se pueden reabrir períodos finalizados');
            }
            
            // Reabrir como inactivo
            $periodo->update([
                'estado' => 'inactivo',
                'subida_habilitada' => false
            ]);
            
            Log::info("Período {$periodo->nombre} (ID: {$periodo->id}) reabierto por usuario");
            
            return back()->with('success', 'Período reabierto exitosamente. Puedes habilitarlo si lo deseas.');
            
        } catch (\Exception $e) {
            Log::error('Error al reabrir período: ' . $e->getMessage());
            return back()->with('error', 'Error al reabrir el período');
        }
    }

    public function generarPeriodosManualmente()
    {
        try {
            Periodo::generarPeriodosFuturosSiEsNecesario();
            
            $count = Periodo::count();
            
            return response()->json([
                'success' => true,
                'message' => "✅ Períodos generados. Total: {$count} períodos."
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error al generar períodos: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => '❌ Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function documentos($id)
    {
        $periodo = Periodo::with(['documentos.maestro'])->findOrFail($id);
        return view('periodos.documentos', compact('periodo'));
    }
}