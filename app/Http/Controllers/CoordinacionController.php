<?php

namespace App\Http\Controllers;

use App\Models\Coordinacion;
use App\Models\Maestro;
use Illuminate\Http\Request;

class CoordinacionController extends Controller
{
    public function index()
    {
        $coordinaciones = Coordinacion::withCount('maestros')->get();
        return view('coordinaciones.index', compact('coordinaciones'));
    }
    
    public function create()
    {
        return view('coordinaciones.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:coordinaciones,nombre',
        ]);
        
        Coordinacion::create($request->all());
        
        return redirect()->route('coordinaciones.index')
                         ->with('success', 'Coordinación creada exitosamente.');
    }
    
    public function show($id)
    {
        try {
            $coordinacion = Coordinacion::findOrFail($id);
            
            // Obtener maestros con sus documentos y contar documentos por tipo
            $maestros = $coordinacion->maestros()
                ->with(['documentos' => function($query) {
                    $query->select('id', 'maestro_id', 'tipo', 'created_at');
                }])
                ->orderBy('apellido_paterno', 'asc')
                ->orderBy('apellido_materno', 'asc') 
                ->orderBy('nombres', 'asc')
                ->get();
            
            // Calcular progreso de documentos para cada maestro
            $maestros->each(function($maestro) {
                $maestro->progresoDocumentos = $this->calcularProgresoDocumentos($maestro);
            });
            
            return view('coordinaciones.show', compact('coordinacion', 'maestros'));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('coordinaciones.index')
                             ->with('error', 'Coordinación no encontrada.');
        }
    }
    
   // FUNCIÓN DE ESTADÍSTICAS COMPLETA Y CORREGIDA
public function estadisticas($id)
{
    try {
        $coordinacion = Coordinacion::findOrFail($id);
        
        // Obtener todos los maestros de esta coordinación con sus documentos
        $maestros = $coordinacion->maestros()->with('documentos')->get();
        
        // Calcular estadísticas básicas
        $totalMaestros = $maestros->count();
        $hombres = $maestros->where('sexo', 'Masculino')->count();
        $mujeres = $maestros->where('sexo', 'Femenino')->count();
        $otros = $maestros->where('sexo', 'Otro')->count();
        $sinSexo = $maestros->whereNull('sexo')->count();
        
        // Calcular distribución de edades
        $edades18_30 = $maestros->where('edad', '>=', 18)->where('edad', '<=', 30)->count();
        $edades31_40 = $maestros->where('edad', '>=', 31)->where('edad', '<=', 40)->count();
        $edades41_50 = $maestros->where('edad', '>=', 41)->where('edad', '<=', 50)->count();
        $edades51_60 = $maestros->where('edad', '>=', 51)->where('edad', '<=', 60)->count();
        $edades61_plus = $maestros->where('edad', '>=', 61)->count();

        // CORRECCIÓN: Usar maximo_grado_academico en lugar de nivel_academico
        $licenciatura = $maestros->where('maximo_grado_academico', 'Licenciatura')->count();
        $maestria = $maestros->where('maximo_grado_academico', 'Maestría')->count();
        $doctorado = $maestros->where('maximo_grado_academico', 'Doctorado')->count();
        
        // También contar especialidad si existe
        $especialidad = $maestros->where('maximo_grado_academico', 'Especialidad')->count();
        
        // Calcular estadísticas de estado de actividad
        $maestrosActivos = $maestros->where('estado', 'Activo')->count();
        $maestrosInactivos = $maestros->where('estado', 'Inactivo')->count();
        
        // Si no existe el campo 'estado', calcular basado en otra lógica
        if ($maestrosActivos === 0 && $maestrosInactivos === 0) {
            // Verificar si existe el campo 'activo'
            if ($maestros->first() && isset($maestros->first()->activo)) {
                $maestrosActivos = $maestros->where('activo', 1)->count();
                $maestrosInactivos = $maestros->where('activo', 0)->count();
            } else {
                // Asumir que todos los maestros están activos si no hay campo estado
                $maestrosActivos = $totalMaestros;
                $maestrosInactivos = 0;
            }
        }
        
        // Calcular estadísticas de documentos
        $documentosCompletos = 0;
        $documentosPendientes = 0;
        $documentosFaltantes = 0;
        
        // Tipos de documentos requeridos
        $tiposDocumentos = [
            'cst' => 'CST',
            'iufim' => 'IUFIM', 
            'comprobante_domicilio' => 'Comprobante Domicilio',
            'oficio_ingresos' => 'Oficio Ingresos',
            'declaracion_anual' => 'Declaración Anual',
            'comprobante_seguro_social' => 'Seguro Social'
        ];
        
        // Inicializar array para documentos por tipo
        $documentosPorTipo = [];
        foreach ($tiposDocumentos as $tipo => $nombre) {
            $documentosPorTipo[$tipo] = [
                'nombre' => $nombre,
                'completados' => 0,
                'porcentaje' => 0
            ];
        }
        
        // Contar documentos por maestro
        foreach ($maestros as $maestro) {
            $documentosSubidos = $maestro->documentos->count();
            $totalDocumentosRequeridos = count($tiposDocumentos);
            
            // Contar documentos por tipo
            foreach ($tiposDocumentos as $tipo => $nombre) {
                $tieneDocumento = $maestro->documentos->where('tipo', $tipo)->count() > 0;
                if ($tieneDocumento) {
                    $documentosPorTipo[$tipo]['completados']++;
                }
            }
            
            // Clasificar estado de documentos del maestro
            if ($documentosSubidos == 0) {
                $documentosFaltantes++;
            } elseif ($documentosSubidos == $totalDocumentosRequeridos) {
                $documentosCompletos++;
            } else {
                $documentosPendientes++;
            }
        }
        
        // Calcular porcentajes para cada tipo de documento
        foreach ($documentosPorTipo as $tipo => $datos) {
            if ($totalMaestros > 0) {
                $documentosPorTipo[$tipo]['porcentaje'] = ($datos['completados'] / $totalMaestros) * 100;
            }
        }
        
        // Determinar si la coordinación está activa
        $estaActiva = $totalMaestros > 0;
        
        return view('coordinaciones.estadisticas', compact(
            'coordinacion', 
            'totalMaestros',
            'hombres',
            'mujeres', 
            'otros',
            'sinSexo',
            'estaActiva',
            'licenciatura',
            'maestria',
            'doctorado',
            'especialidad',
            'maestrosActivos',
            'maestrosInactivos',
            'documentosCompletos',
            'documentosPendientes',
            'documentosFaltantes',
            'documentosPorTipo',
            'edades18_30',
            'edades31_40', 
            'edades41_50',
            'edades51_60',
            'edades61_plus'
        ));
        
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return redirect()->route('coordinaciones.index')
                         ->with('error', 'Coordinación no encontrada.');
    }
}

public function edit($id)
{
    try {
        $coordinacion = Coordinacion::findOrFail($id);
        return view('coordinaciones.edit', compact('coordinacion'));
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return redirect()->route('coordinaciones.index')
                         ->with('error', 'Coordinación no encontrada.');
    }
}
    public function update(Request $request, $id)
    {
        try {
            $coordinacion = Coordinacion::findOrFail($id);
            
            $request->validate([
                'nombre' => 'required|string|max:100|unique:coordinaciones,nombre,' . $coordinacion->id,
            ]);
            
            $coordinacion->update($request->all());
            
            return redirect()->route('coordinaciones.index')
                             ->with('success', 'Coordinación actualizada exitosamente.');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('coordinaciones.index')
                             ->with('error', 'Coordinación no encontrada.');
        }
    }
    
    public function destroy($id)
    {
        try {
            $coordinacion = Coordinacion::findOrFail($id);
            
            // Verificar si hay maestros asociados antes de eliminar
            if ($coordinacion->maestros()->count() > 0) {
                return redirect()->route('coordinaciones.index')
                                 ->with('error', 'No se puede eliminar la coordinación porque tiene maestros asociados.');
            }
            
            $coordinacion->delete();
            
            return redirect()->route('coordinaciones.index')
                             ->with('success', 'Coordinación eliminada exitosamente.');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('coordinaciones.index')
                             ->with('error', 'Coordinación no encontrada.');
        }
    }

    // MÉTODO PARA ACTUALIZAR ESTADO DEL MAESTRO
    public function updateMaestroStatus(Request $request, $coordinacionId, $maestroId)
    {
        try {
            // Verificar que la coordinación existe
            $coordinacion = Coordinacion::findOrFail($coordinacionId);
            
            // Verificar que el maestro existe y pertenece a la coordinación
            $maestro = Maestro::where('id', $maestroId)
                            ->where('coordinacion_id', $coordinacionId)
                            ->firstOrFail();
            
            $request->validate([
                'activo' => 'required|boolean'
            ]);
            
            $maestro->update([
                'activo' => $request->activo
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Estado del maestro actualizado correctamente',
                'maestro' => [
                    'id' => $maestro->id,
                    'activo' => $maestro->activo,
                    'nombre_completo' => $maestro->nombres . ' ' . $maestro->apellido_paterno
                ]
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Maestro no encontrado en esta coordinación'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el estado: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Calcular progreso de documentos para un maestro
     */
    private function calcularProgresoDocumentos($maestro)
    {
        $tiposDocumentos = [
            'cst', 'iufim', 'comprobante_domicilio', 
            'oficio_ingresos', 'declaracion_anual', 'comprobante_seguro_social'
        ];
        
        $totalDocumentos = count($tiposDocumentos);
        $documentosSubidos = 0;
        
        foreach ($tiposDocumentos as $tipo) {
            if ($maestro->documentos->where('tipo', $tipo)->count() > 0) {
                $documentosSubidos++;
            }
        }
        
        $porcentaje = $totalDocumentos > 0 ? ($documentosSubidos / $totalDocumentos) * 100 : 0;
        $faltantes = $totalDocumentos - $documentosSubidos;
        
        return [
            'total' => $totalDocumentos,
            'subidos' => $documentosSubidos,
            'faltantes' => $faltantes,
            'porcentaje' => round($porcentaje, 2)
        ];
    }
}