<?php

namespace App\Http\Controllers;

use App\Models\Maestro;
use App\Models\Periodo;
use App\Models\Coordinacion;
use Illuminate\Http\Request;

class MaestroController extends Controller
{
    public function index(Request $request)
    {
        $coordinacionId = $request->input('coordinacion_id', 'all');
        
        $query = Maestro::with(['coordinacion', 'gradosAcademicos']);
        
        if ($coordinacionId !== 'all') {
            $query->where('coordinacion_id', $coordinacionId);
        }
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombres', 'LIKE', "%{$search}%")
                  ->orWhere('apellido_paterno', 'LIKE', "%{$search}%")
                  ->orWhere('apellido_materno', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $maestros = $query->paginate(12);
        $coordinaciones = Coordinacion::all();
        
        return view('maestros.index', compact('maestros', 'coordinaciones', 'coordinacionId'));
    }
    
    public function create()
    {
        $coordinaciones = Coordinacion::all();
        return view('maestros.create', compact('coordinaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'coordinacion_id' => 'required|exists:coordinaciones,id',
            'nombres' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'maximo_grado_academico' => 'required|in:Licenciatura,Especialidad,Maestría,Doctorado',
            'anio_ingreso' => 'nullable|integer|max:' . (date('Y') + 1),
            'fecha_nacimiento' => 'required|date|before:today',
            'edad' => 'required|integer|min:18|max:100',
            'sexo' => 'nullable|in:Masculino,Femenino,Otro',
            'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Unión Libre',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|email|unique:maestros,email',
            'direccion' => 'nullable|string|max:255',
            'rfc' => 'required|string|size:13|unique:maestros,rfc|regex:/^[A-Z0-9]{13}$/',
            'curp' => 'required|string|size:18|unique:maestros,curp|regex:/^[A-Z0-9]{18}$/',
        ], [
            'fecha_nacimiento.before' => 'La fecha de nacimiento no puede ser futura.',
            'edad.min' => 'La edad mínima debe ser 18 años.',
            'edad.max' => 'La edad máxima no puede exceder 100 años.',
            'rfc.size' => 'El RFC debe tener exactamente 13 caracteres.',
            'rfc.regex' => 'El RFC solo puede contener letras mayúsculas y números.',
            'curp.size' => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.regex' => 'La CURP solo puede contener letras mayúsculas y números.',
        ]);

        $maestro = Maestro::create($validated);

        return redirect()->route('maestros.show', $maestro->id)
                         ->with('success', 'Maestro creado exitosamente. Ahora puedes agregar sus grados académicos.');
    }
    
    public function show($id, Request $request)
    {
        try {
            $maestro = Maestro::with([
                'coordinacion',
                'gradosAcademicos',
                'periodos'
            ])->findOrFail($id);
            
            $periodos = Periodo::all();
            $periodoSeleccionado = $request->input('periodo_id');

            // Calcular antigüedad TOTAL siempre
            $antiguedadTotal = $this->calcularAntiguedadTotal($maestro);

            return view('maestros.show', compact(
                'maestro', 
                'antiguedadTotal',
                'periodos',
                'periodoSeleccionado'
            ));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('maestros.index')
                             ->with('error', 'Maestro no encontrado.');
        } catch (\Exception $e) {
            return redirect()->route('maestros.index')
                             ->with('error', 'Error al cargar el maestro: ' . $e->getMessage());
        }
    }
    
    public function edit(Maestro $maestro)
    {
        $coordinaciones = Coordinacion::all();
        return view('maestros.edit', compact('maestro', 'coordinaciones'));
    }
    
    public function update(Request $request, Maestro $maestro)
    {
        $request->validate([
            'coordinacion_id' => 'required|exists:coordinaciones,id',
            'nombres' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'maximo_grado_academico' => 'required|in:Licenciatura,Especialidad,Maestría,Doctorado',
            'anio_ingreso' => 'nullable|integer|max:' . (date('Y') + 1),
            'fecha_nacimiento' => 'required|date',
            'edad' => 'required|integer|min:18|max:100',
            'sexo' => 'nullable|in:Masculino,Femenino,Otro',
            'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Unión Libre',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|email|unique:maestros,email,' . $maestro->id,
            'direccion' => 'nullable|string',
            'rfc' => 'required|string|max:13|unique:maestros,rfc,' . $maestro->id,
            'curp' => 'required|string|max:18|unique:maestros,curp,' . $maestro->id,
        ]);
        
        $maestro->update($request->all());
        
        return redirect()->route('maestros.show', $maestro->id)
                        ->with('success', 'Maestro actualizado exitosamente.');
    }
    
    public function destroy(Maestro $maestro)
    {
        $maestro->delete();
        
        return redirect()->route('maestros.index')
                        ->with('success', 'Maestro eliminado exitosamente.');
    }

    // =============================================
    // FUNCIONES CORREGIDAS PARA CÁLCULO DE ANTIGÜEDAD
    // =============================================

    public function mostrarCalculoAntiguedad(Maestro $maestro)
    {
        $periodos = Periodo::all();

        return view('maestros.calculo-antiguedad', compact(
            'maestro', 
            'periodos'
        ));
    }

    public function calcularYGuardarAntiguedad(Request $request, Maestro $maestro)
    {
        // Verificar si el maestro tiene año de ingreso
        if (!$maestro->anio_ingreso) {
            return redirect()->back()
                           ->with('error', 'El maestro no tiene año de ingreso definido. Por favor, regístrelo primero.')
                           ->withInput();
        }

        $request->validate([
            'periodo_actual' => 'required|exists:periodos,id',
            'periodos_meses' => 'required|string'
        ]);

        $periodosMeses = json_decode($request->periodos_meses, true);
        
        if (!$periodosMeses) {
            return redirect()->back()
                           ->with('error', 'No se han seleccionado periodos válidos.')
                           ->withInput();
        }

        $periodo = Periodo::find($request->periodo_actual);
        $anioPeriodo = $this->extraerAnioDePeriodo($periodo->nombre);

        // ELIMINAR registros anteriores del MISMO periodo actual para evitar duplicados
        $maestro->periodos()
                ->wherePivot('periodo_id', $request->periodo_actual)
                ->detach();

        // Procesar cada año y sus meses (SOLO los seleccionados en el formulario)
        $totalMesesSeleccionados = 0;
        foreach ($periodosMeses as $anio => $meses) {
            if (count($meses) > 0) {
                // Guardar en la relación maestro_periodo
                $maestro->periodos()->attach($request->periodo_actual, [
                    'meses_trabajados' => json_encode($meses),
                    'total_meses' => count($meses),
                    'anio_periodo' => $anio
                ]);
                
                $totalMesesSeleccionados += count($meses);
            }
        }

        // Calcular antigüedad SOLO de los periodos seleccionados
        $antiguedad = $this->calcularAntiguedadSeleccionada($periodosMeses);

        // Obtener los meses trabajados del último año procesado
        $ultimoAnio = max(array_keys($periodosMeses));
        $mesesTrabajados = $periodosMeses[$ultimoAnio] ?? [];

        // Redirigir a la vista de resultado
        return view('maestros.resultado-antiguedad', compact(
            'maestro', 
            'antiguedad',
            'anioPeriodo',
            'mesesTrabajados',
            'periodo',
            'totalMesesSeleccionados'
        ));
    }

    /**
     * MÉTODO NUEVO: Extrae el año del nombre del periodo
     */
    private function extraerAnioDePeriodo($nombrePeriodo)
    {
        preg_match('/(\d{4})/', $nombrePeriodo, $matches);
        return isset($matches[1]) ? (int)$matches[1] : date('Y');
    }

    /**
     * NUEVO MÉTODO: Calcula antigüedad SOLO de los periodos seleccionados
     */
    private function calcularAntiguedadSeleccionada($periodosMeses)
    {
        $totalMesesTrabajados = 0;
        $detallePeriodos = [];

        foreach ($periodosMeses as $anio => $meses) {
            $mesesCount = count($meses);
            
            if ($mesesCount > 0) {
                $totalMesesTrabajados += $mesesCount;
                
                $detallePeriodos[] = [
                    'anio' => $anio,
                    'meses' => $meses,
                    'total_meses' => $mesesCount,
                    'meses_nombres' => $this->convertirMesesANombres($meses)
                ];
            }
        }

        // Calcular años y meses basado SOLO en meses seleccionados
        $aniosTotales = floor($totalMesesTrabajados / 12);
        $mesesRestantes = $totalMesesTrabajados % 12;

        return [
            'total_meses_trabajados' => $totalMesesTrabajados,
            'anios' => $aniosTotales,
            'meses' => $mesesRestantes,
            'total_meses' => $totalMesesTrabajados,
            'detalle_periodos' => $detallePeriodos
        ];
    }

    /**
     * MÉTODO EXISTENTE: Calcular antigüedad total (para mostrar en otras vistas)
     */
    private function calcularAntiguedadTotal($maestro)
    {
        $anioIngreso = $maestro->anio_ingreso;

        if (!$anioIngreso) {
            return [
                'error' => 'No se ha definido el año de ingreso',
                'anios' => 0,
                'meses' => 0,
                'total_meses' => 0
            ];
        }

        // Sumar SOLO los meses trabajados registrados en periodos
        $totalMesesTrabajados = 0;
        $detallePeriodos = [];

        foreach ($maestro->periodos as $periodo) {
            $mesesPeriodo = json_decode($periodo->pivot->meses_trabajados, true) ?? [];
            $mesesCount = count($mesesPeriodo);
            
            $totalMesesTrabajados += $mesesCount;
            
            $detallePeriodos[] = [
                'periodo' => $periodo->nombre,
                'anio' => $periodo->pivot->anio_periodo,
                'meses' => $mesesPeriodo,
                'total_meses' => $mesesCount,
                'meses_nombres' => $this->convertirMesesANombres($mesesPeriodo)
            ];
        }

        // Calcular años y meses basado SOLO en meses trabajados
        $aniosTotales = floor($totalMesesTrabajados / 12);
        $mesesRestantes = $totalMesesTrabajados % 12;

        return [
            'anio_ingreso' => $anioIngreso,
            'anio_actual' => date('Y'),
            'total_meses_trabajados' => $totalMesesTrabajados,
            'anios' => $aniosTotales,
            'meses' => $mesesRestantes,
            'total_meses' => $totalMesesTrabajados,
            'detalle_periodos' => $detallePeriodos
        ];
    }

    /**
     * MÉTODO EXISTENTE: Convertir números de meses a nombres
     */
    private function convertirMesesANombres($mesesNumeros)
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $nombres = [];
        foreach ($mesesNumeros as $mes) {
            if (isset($meses[$mes])) {
                $nombres[] = $meses[$mes];
            }
        }

        return $nombres;
    }

    public function mostrarHistorialAntiguedad(Maestro $maestro)
    {
        $antiguedad = $this->calcularAntiguedadTotal($maestro);
        $periodosTrabajados = $maestro->periodos()
            ->orderBy('pivot_anio_periodo', 'desc')
            ->orderBy('periodos.id', 'desc')
            ->get();

        return view('maestros.historial-antiguedad', compact(
            'maestro',
            'antiguedad',
            'periodosTrabajados'
        ));
    }

    public function eliminarPeriodoMaestro(Request $request, Maestro $maestro)
    {
        $request->validate([
            'periodo_id' => 'required|exists:periodos,id',
            'anio_periodo' => 'required|integer'
        ]);

        $maestro->periodos()
                ->wherePivot('periodo_id', $request->periodo_id)
                ->wherePivot('anio_periodo', $request->anio_periodo)
                ->detach();

        return redirect()->route('maestros.historial-antiguedad', $maestro->id)
                         ->with('success', 'Periodo eliminado correctamente.');
    }

    public function actualizarAnioIngreso(Request $request, Maestro $maestro)
    {
        $request->validate([
            'anio_ingreso' => 'required|integer|min:1950|max:' . date('Y')
        ]);

        try {
            $maestro->update([
                'anio_ingreso' => $request->anio_ingreso
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Año de ingreso actualizado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el año de ingreso'
            ], 500);
        }
    }

    // =============================================
// FUNCIONES NUEVAS PARA EL DASHBOARD DEL PROFESOR
// =============================================

/**
 * Mostrar formulario de completar perfil para profesores
 */
public function mostrarFormularioPerfil()
{
    try {
        // Verificar si el usuario ya tiene un perfil de maestro
        $maestroExistente = null;
        
        if (\Schema::hasColumn('maestros', 'user_id')) {
            $maestroExistente = Maestro::where('user_id', auth()->id())->first();
        } else {
            $maestroExistente = Maestro::where('email', auth()->user()->email)->first();
        }
        
        if ($maestroExistente) {
            return redirect()->route('profesor.dashboard');
        }

        $coordinaciones = Coordinacion::all();
        
        // CORRECTO - vista del formulario
        return view('dashboard.profesor', compact('coordinaciones'));
        
    } catch (\Exception $e) {
        $coordinaciones = Coordinacion::all();
        return view('dashboard.profesor', compact('coordinaciones'));
    }
}
/**
 * Guardar perfil del profesor - VERSIÓN CORREGIDA
 */
public function guardarPerfilProfesor(Request $request)
{
    try {
        \Log::info('=== GUARDAR PERFIL - VERSIÓN CORREGIDA ===');
        \Log::info('User ID: ' . auth()->id());
        \Log::info('User Email: ' . auth()->user()->email);

        $validated = $request->validate([
            'coordinacion_id' => 'required|exists:coordinaciones,id',
            'nombres' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:50',
            'apellido_materno' => 'nullable|string|max:50',
            'maximo_grado_academico' => 'required|in:Licenciatura,Especialidad,Maestría,Doctorado',
            'anio_ingreso' => 'nullable|integer|max:' . (date('Y') + 1),
            'fecha_nacimiento' => 'required|date|before:today',
            'edad' => 'required|integer|min:18|max:100',
            'sexo' => 'nullable|in:Masculino,Femenino',
            'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|email|unique:maestros,email',
            'direccion' => 'nullable|string|max:255',
            'rfc' => 'required|string|size:13|unique:maestros,rfc|regex:/^[A-Z0-9]{13}$/',
            'curp' => 'required|string|size:18|unique:maestros,curp|regex:/^[A-Z0-9]{18}$/',
        ]);

        \Log::info('Validación pasada');

        // CREACIÓN MANUAL - ESTO SÍ FUNCIONA
        $maestro = new Maestro();
        $maestro->user_id = auth()->id(); // ESTO ES CLAVE
        $maestro->coordinacion_id = $validated['coordinacion_id'];
        $maestro->nombres = $validated['nombres'];
        $maestro->apellido_paterno = $validated['apellido_paterno'];
        $maestro->apellido_materno = $validated['apellido_materno'] ?? null;
        $maestro->maximo_grado_academico = $validated['maximo_grado_academico'];
        $maestro->anio_ingreso = $validated['anio_ingreso'] ?? null;
        $maestro->fecha_nacimiento = $validated['fecha_nacimiento'];
        $maestro->edad = $validated['edad'];
        $maestro->sexo = $validated['sexo'] ?? null;
        $maestro->estado_civil = $validated['estado_civil'] ?? null;
        $maestro->telefono = $validated['telefono'] ?? null;
        $maestro->email = $validated['email'];
        $maestro->direccion = $validated['direccion'] ?? null;
        $maestro->rfc = $validated['rfc'];
        $maestro->curp = $validated['curp'];
        
        $maestro->save();

        \Log::info('Maestro guardado. ID: ' . $maestro->id . ', User ID: ' . $maestro->user_id);

        // VERIFICACIÓN INMEDIATA
        $maestroVerificado = Maestro::find($maestro->id);
        \Log::info('Verificación - ID: ' . $maestroVerificado->id . ', User ID: ' . $maestroVerificado->user_id);

        \Log::info('Redirigiendo a dashboard...');
        
        return redirect('/profesor/dashboard')
                     ->with('success', 'Perfil completado exitosamente. ¡Bienvenido al sistema!');

    } catch (\Exception $e) {
        \Log::error('ERROR: ' . $e->getMessage());
        \Log::error('Trace: ' . $e->getTraceAsString());
        return back()->with('error', 'Error al guardar el perfil: ' . $e->getMessage());
    }
}
public function dashboard()
{
    try {
        \Log::info('=== DASHBOARD - BÚSQUEDA MEJORADA ===');
        \Log::info('User ID: ' . auth()->id());
        \Log::info('User Email: ' . auth()->user()->email);

        // Buscar por user_id
        $maestro = Maestro::where('user_id', auth()->id())
            ->with(['documentos.revisadoPor', 'coordinacion']) // Añadir revisadoPor
            ->first();
        
        \Log::info('Búsqueda por user_id ' . auth()->id() . ': ' . ($maestro ? 'ENCONTRADO - ID: ' . $maestro->id : 'NO ENCONTRADO'));

        if (!$maestro) {
            \Log::warning('No se encontró perfil, redirigiendo a completar perfil');
            return redirect()->route('profesor.completar-perfil');
        }

        // ============ NUEVO CÓDIGO AÑADIDO ============
        // Tipos de documentos base (igual que en el primer método)
        $tiposBase = [
            'cst' => ['nombre' => 'Constancia de Situación Fiscal (CST)', 'icono' => 'file-contract'],
            'iufim' => ['nombre' => 'Documento IUFIM', 'icono' => 'file-invoice'],
            'comprobante_domicilio' => ['nombre' => 'Comprobante de Domicilio', 'icono' => 'home'],
            'oficio_ingresos' => ['nombre' => 'Oficio de Ingresos', 'icono' => 'money-bill-wave'],
            'declaracion_anual' => ['nombre' => 'Declaración Anual', 'icono' => 'file-alt'],
            'comprobante_seguro_social' => ['nombre' => 'Comprobante de Seguro Social', 'icono' => 'shield-alt'],
            'curriculum' => ['nombre' => 'Curriculum Vitae', 'icono' => 'file-alt'],
            'cedula_profesional' => ['nombre' => 'Cédula Profesional', 'icono' => 'id-card'],
            'titulo' => ['nombre' => 'Título Profesional', 'icono' => 'graduation-cap']
        ];
        
        $coordinacionId = $maestro->coordinacion_id ?? 1;
        
        // Documentos requeridos por coordinación
        $documentosPorCoordinacion = [
            1 => ['cst', 'iufim', 'comprobante_domicilio'],
            2 => ['cst', 'iufim', 'oficio_ingresos', 'declaracion_anual'],
            3 => ['cst', 'iufim', 'comprobante_seguro_social', 'comprobante_domicilio'],
        ];
        
        // Tipos permitidos para esta coordinación
        $tiposPermitidos = $documentosPorCoordinacion[$coordinacionId] ?? [
            'cst', 'iufim', 'comprobante_domicilio', 
            'oficio_ingresos', 'declaracion_anual', 'comprobante_seguro_social'
        ];
        
        \Log::info("Coordinación ID: {$coordinacionId}, Tipos permitidos: " . implode(', ', $tiposPermitidos));
        
        // Filtrar solo los tipos permitidos para mostrar
        $tiposDocumentos = [];
        foreach ($tiposPermitidos as $tipo) {
            if (isset($tiposBase[$tipo])) {
                $tiposDocumentos[$tipo] = $tiposBase[$tipo];
            }
        }
        
        // Crear colecciones como en el primer método
        $documentosRechazados = collect([]);
        $documentosAprobados = collect([]);
        $documentosPendientes = collect([]);
        
        if ($maestro->documentos && $maestro->documentos->count() > 0) {
            foreach ($maestro->documentos as $documento) {
                if ($documento->estado == 'rechazado') {
                    $documentosRechazados->push($documento);
                    \Log::info("Documento rechazado encontrado: {$documento->tipo}, ID: {$documento->id}");
                } elseif ($documento->estado == 'aprobado') {
                    $documentosAprobados->push($documento);
                } elseif ($documento->estado == 'pendiente') {
                    $documentosPendientes->push($documento);
                }
            }
        }
        
        \Log::info("Documentos rechazados después de filtrar: " . $documentosRechazados->count());
        
        // Crear estadísticas con la estructura que espera la vista
        $estadisticas = [
            'total' => $maestro->documentos->count(),
            'aprobados' => $documentosAprobados->count(),
            'rechazados' => $documentosRechazados->count(),
            'pendientes' => $documentosPendientes->count(),
            'porcentaje' => count($tiposDocumentos) > 0 ? 
                round(($maestro->documentos->count() / count($tiposDocumentos)) * 100) : 0
        ];
        
        \Log::info('Mostrando dashboard para: ' . $maestro->nombres);
        \Log::info("Estadísticas finales: " . json_encode($estadisticas));
        
        // Pasar datos a la vista con la estructura CORRECTA
        return view('dashboard.profesor-dashboard', compact(
            'maestro', 
            'tiposDocumentos',
            'estadisticas',
            'documentosRechazados',
            'documentosAprobados',
            'documentosPendientes'
        ));
        
    } catch (\Exception $e) {
        \Log::error('ERROR en dashboard: ' . $e->getMessage());
        return redirect()->route('profesor.completar-perfil')
                         ->with('error', 'Error al cargar el dashboard: ' . $e->getMessage());
    }
}

/**
 * Función auxiliar para obtener actividades recientes (AGREGA ESTA FUNCIÓN)
 */
private function obtenerActividadesRecientes($documentos)
{
    $actividades = [];
    
    if (!$documentos || $documentos->isEmpty()) {
        return $actividades;
    }
    
    // Ordenar documentos por fecha de actualización (más recientes primero)
    $documentosOrdenados = $documentos->sortByDesc('updated_at')->take(3);
    
    foreach ($documentosOrdenados as $documento) {
        $actividad = [
            'titulo' => $this->obtenerNombreDocumento($documento->tipo),
            'descripcion' => $this->obtenerDescripcionActividad($documento),
            'tipo' => $documento->estado,
            'tiempo' => $this->calcularTiempo($documento->updated_at)
        ];
        
        $actividades[] = $actividad;
    }
    
    return $actividades;
}

/**
 * Función auxiliar para obtener nombre del documento
 */
private function obtenerNombreDocumento($tipo)
{
    $nombres = [
        'cst' => 'CST (Constancia de Situación Fiscal)',
        'iufim' => 'Documento IUFIM',
        'comprobante_domicilio' => 'Comprobante de Domicilio',
        'oficio_ingresos' => 'Oficio de Ingresos',
        'declaracion_anual' => 'Declaración Anual',
        'comprobante_seguro_social' => 'Comprobante de Seguro Social'
    ];
    
    return $nombres[$tipo] ?? 'Documento';
}

/**
 * Función auxiliar para obtener descripción de actividad
 */
private function obtenerDescripcionActividad($documento)
{
    switch ($documento->estado) {
        case 'aprobado':
            return "Documento aprobado por administrador";
        case 'rechazado':
            return "Documento rechazado - Revisar observaciones";
        case 'observado':
            return "Documento observado - Revisar comentarios";
        case 'pendiente':
            return "Documento subido - Pendiente de revisión";
        default:
            return "Documento actualizado";
    }
}

/**
 * Función auxiliar para calcular tiempo relativo
 */
private function calcularTiempo($fecha)
{
    if (!$fecha) {
        return "Recién";
    }
    
    $diferencia = now()->diffInMinutes($fecha);
    
    if ($diferencia < 1) {
        return "Recién";
    } elseif ($diferencia < 60) {
        return "Hace {$diferencia} minutos";
    } elseif ($diferencia < 1440) {
        $horas = floor($diferencia / 60);
        return "Hace {$horas} " . ($horas == 1 ? 'hora' : 'horas');
    } else {
        $dias = floor($diferencia / 1440);
        return "Hace {$dias} " . ($dias == 1 ? 'día' : 'días');
    }
}

/**
 * Perfil del profesor (vista personalizada para el profesor)
 */
public function miPerfil()
{
    try {
        $maestro = null;
        
        // Verificar si la columna user_id existe
        if (\Schema::hasColumn('maestros', 'user_id')) {
            $maestro = Maestro::where('user_id', auth()->id())->first();
        } else {
            // Método alternativo: buscar por email
            $maestro = Maestro::where('email', auth()->user()->email)->first();
        }
        
        if (!$maestro) {
            return redirect()->route('profesor.completar-perfil');
        }

        // Calcular antigüedad para el perfil del profesor
        $antiguedad = $this->calcularAntiguedadTotal($maestro);

        return view('dashboard.mi-perfil', compact('maestro', 'antiguedad'));
        
    } catch (\Exception $e) {
        return redirect()->route('dashboard.profesor-dashboard')
                         ->with('error', 'Error al cargar el perfil: ' . $e->getMessage());
    }
}

/**
 * Historial de antigüedad del profesor (vista personalizada)
 */
public function miAntiguedad()
{
    try {
        $maestro = null;
        
        // Verificar si la columna user_id existe
        if (\Schema::hasColumn('maestros', 'user_id')) {
            $maestro = Maestro::where('user_id', auth()->id())->first();
        } else {
            // Método alternativo: buscar por email
            $maestro = Maestro::where('email', auth()->user()->email)->first();
        }
        
        if (!$maestro) {
            return redirect()->route('profesor.completar-perfil');
        }

        $antiguedad = $this->calcularAntiguedadTotal($maestro);
        $periodosTrabajados = $maestro->periodos()
            ->orderBy('pivot_anio_periodo', 'desc')
            ->orderBy('periodos.id', 'desc')
            ->get();

        return view('dashboard.mi-antiguedad', compact('maestro', 'antiguedad', 'periodosTrabajados'));
        
    } catch (\Exception $e) {
        return redirect()->route('profesor.dashboard')
                         ->with('error', 'Error al cargar el historial: ' . $e->getMessage());
    }
}
}