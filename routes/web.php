<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MaestroController;
use App\Http\Controllers\CoordinacionController;
use App\Http\Controllers\GradoAcademicoController;
use App\Http\Controllers\DocumentoMaestroController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\PeriodoController;
use App\Http\Controllers\UserController;

// ==================== RUTAS PÚBLICAS ====================
Route::get('/', function () {
    return view('inicio');
})->name('inicio');
// routes/web.php

// Grupo de rutas para períodos - SOLO ADMIN
Route::prefix('periodos')->middleware(['auth'])->group(function () {
    
    // ✅ VISTA PRINCIPAL (ÚNICA VISTA NECESARIA)
    Route::get('/', [PeriodoController::class, 'index'])
         ->name('periodos.index');
    
    // ✅ HABILITAR/DESHABILITAR SUBIDA (LO MÁS IMPORTANTE)
    Route::post('/{periodo}/toggle-subida', [PeriodoController::class, 'toggleSubida'])
         ->name('periodos.toggle-subida');
    
    // ✅ GENERAR PERÍODOS AUTOMÁTICAMENTE (MANUAL)
    Route::post('/generar-manualmente', [PeriodoController::class, 'generarPeriodosManualmente'])
         ->name('periodos.generar-manualmente');
    
    // ✅ VER DOCUMENTOS POR PERÍODO (OPCIONAL)
    Route::get('/{periodo}/documentos', [PeriodoController::class, 'documentos'])
         ->name('periodos.documentos');
});



// Autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Recuperación de contraseña
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Documentos públicos (ver y descargar)
Route::get('/documentos/{id}/ver', [DocumentoMaestroController::class, 'verDocumento'])
    ->name('documentos.ver');
Route::get('/documentos/{id}/descargar', [DocumentoMaestroController::class, 'descargar'])
    ->name('documentos.descargar');

// ==================== RUTAS PARA TODOS LOS AUTENTICADOS ====================
Route::middleware(['auth'])->group(function () {
    
    // ===== DASHBOARD PRINCIPAL (redirección inteligente) =====
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        switch($user->role) {
            case 'admin':
                return redirect()->route('dashboard.admin');
            case 'profesor':
            case 'maestro':
                return redirect()->route('maestro.dashboard');
            case 'coordinacion':
                return redirect()->route('dashboard.coordinacion');
            default:
                abort(403, 'Rol no autorizado');
        }
    })->name('dashboard');
    
    // ===== DASHBOARDS ESPECÍFICOS =====
    // Dashboard Admin (SOLO admin)
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin')->middleware('admin'); // ← ¡MIDDLEWARE AGREGADO!
    
    // Dashboard Profesor/Maestro
    Route::get('/dashboard/profesor', function () {
        return view('dashboard.profesor');
    })->name('dashboard.profesor');
    
    // Dashboard Coordinación
    Route::get('/dashboard/coordinacion', function () {
        $user = Auth::user();
        $coordinacion = $user->coordinacion;
        
        return view('dashboard.coordinacion', compact('coordinacion'));
    })->name('dashboard.coordinacion');
    
    // ===== RUTAS PARA MAESTROS/PROFESORES =====
    Route::prefix('profesor')->group(function () {
        Route::get('/completar-perfil', [MaestroController::class, 'mostrarFormularioPerfil'])
             ->name('profesor.completar-perfil');
        Route::post('/guardar-perfil', [MaestroController::class, 'guardarPerfilProfesor'])
             ->name('profesor.guardar-perfil');
        Route::get('/dashboard', [MaestroController::class, 'dashboard'])
             ->name('profesor.dashboard');
        Route::get('/mi-perfil', [MaestroController::class, 'miPerfil'])
             ->name('profesor.mi-perfil');
        Route::get('/mi-antiguedad', [MaestroController::class, 'miAntiguedad'])
             ->name('profesor.mi-antiguedad');
    });
    
    // Dashboard del maestro
    Route::get('/maestro/dashboard', [DocumentoMaestroController::class, 'dashboardMaestro'])
        ->name('maestro.dashboard');
    
    // Perfil del profesor
    Route::get('/profesor/mi-perfil', function () {
        return view('profesor.perfil');
    })->name('profesor.mi-perfil');
    
    // Documentos del maestro autenticado
    Route::get('/mis-documentos', [DocumentoMaestroController::class, 'mostrarDocumentos'])
        ->name('maestro.mis-documentos');
    Route::post('/mis-documentos/subir', [DocumentoMaestroController::class, 'subirDocumentos'])
        ->name('maestro.subir-documentos');
    
    // ===== RUTAS PARA COORDINACIÓN (Admin y Coordinación) =====
       // Ruta para revisión individual de un maestro específico
    
    Route::get('/coordinaciones/{coordinacionId}/revision-documentos/{maestroId}', [DocumentoMaestroController::class, 'revisionDocumentos'])
    ->name('maestros.revision-documentos');
    // Ruta para mostrar todos los maestros con su estado de documentos
    // En routes/web.php - MODIFICA LA RUTA:
// Ruta para mostrar estado de documentos por coordinación
Route::get('/coordinaciones/{id}/estado-documentos', [DocumentoMaestroController::class, 'estadoDocumentosPorCoordinacion'])
    ->name('coordinaciones.estado-documentos')
    ->middleware('auth');

    Route::prefix('periodos')->name('periodos.')->group(function () {
    Route::get('/', [PeriodoController::class, 'index'])->name('index');
    Route::post('/{periodo}/toggle-subida', [PeriodoController::class, 'toggleSubida'])->name('toggle-subida');
    Route::post('/{periodo}/finalizar', [PeriodoController::class, 'finalizar'])->name('finalizar');
    Route::post('/{periodo}/reabrir', [PeriodoController::class, 'reabrir'])->name('reabrir');
    Route::post('/generar-manualmente', [PeriodoController::class, 'generarPeriodosManualmente'])->name('generar-manualmente');
    Route::get('/{id}/documentos', [PeriodoController::class, 'documentos'])->name('documentos');
});
    // ✅ NUEVA RUTA PARA HISTORIAL (usa la misma estructura)
Route::get('/coordinaciones/{coordinacionId}/historial-documentos/{maestroId}', 
    [DocumentoMaestroController::class, 'historialDocumentos'])
    ->name('maestros.historial-documentos')
    ->middleware(['auth', 'admin']);

    // Operaciones con documentos
    Route::post('/documentos/{id}/observaciones', [DocumentoMaestroController::class, 'updateObservaciones'])
        ->name('documentos.update-observaciones');
    Route::post('/documentos/{id}/aprobar', [DocumentoMaestroController::class, 'aprobar'])
        ->name('documentos.aprobar');
    Route::post('/documentos/{id}/rechazar', [DocumentoMaestroController::class, 'rechazar'])
        ->name('documentos.rechazar');
    Route::post('/documentos/{id}/pendiente', [DocumentoMaestroController::class, 'pendiente'])
        ->name('documentos.pendiente');
    
    // Re-subir documentos
    Route::post('/documentos/{id}/resubir', [DocumentoMaestroController::class, 'resubirDocumento'])
        ->name('documentos.resubir');
    
    // ===== RUTAS ESPECÍFICAS PARA ADMINISTRADORES =====
    Route::middleware(['admin'])->group(function () {
        // Gestión de usuarios (SOLO admin)
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });
        
        // Gestión de maestros (SOLO admin)
        Route::resource('maestros', MaestroController::class);
        
        // Gestión de coordinaciones (SOLO admin)
        Route::resource('coordinaciones', CoordinacionController::class);
        
        // Ver documentos de cualquier maestro (SOLO admin)
        Route::get('/maestros/{maestro}/documentos', [DocumentoMaestroController::class, 'mostrarDocumentos'])
            ->name('maestros.documentos');
        
        // Estadísticas (SOLO admin)
        Route::get('/coordinaciones/{coordinacion}/estadisticas', [CoordinacionController::class, 'estadisticas'])
            ->name('coordinaciones.estadisticas');
            
        // Mostrar coordinación específica (SOLO admin)
        Route::get('/coordinaciones/{id}', [CoordinacionController::class, 'show'])
            ->name('coordinaciones.show');
        
        // Actualizar estado del maestro (SOLO admin)
        Route::put('/coordinaciones/{coordinacion}/maestros/{maestro}/status', 
            [CoordinacionController::class, 'updateMaestroStatus'])
            ->name('coordinaciones.maestros.status');
        
        // Eliminar documento (SOLO admin puede eliminar documentos de otros)
        Route::delete('/documentos/{documentoId}', [DocumentoMaestroController::class, 'eliminarDocumento'])
            ->name('documentos.eliminar');
    });
    
    // ===== RUTAS PARA GRADOS ACADÉMICOS =====
    Route::prefix('grados-academicos')->group(function () {
        Route::get('/create/{maestro_id}', [GradoAcademicoController::class, 'create'])
            ->name('grados-academicos.create');
        Route::post('/store', [GradoAcademicoController::class, 'store'])
            ->name('grados-academicos.store');
        Route::get('/edit/{id}', [GradoAcademicoController::class, 'edit'])
            ->name('grados-academicos.edit');
        Route::delete('/destroy/{id}', [GradoAcademicoController::class, 'destroy'])
            ->name('grados-academicos.destroy');
        Route::get('/{id}/documento', [GradoAcademicoController::class, 'showDocument'])
            ->name('grados-academicos.show-document');
    });
    
    // ===== RUTAS PARA CÁLCULO DE ANTIGÜEDAD =====
    Route::get('/maestros/{maestro}/calcular-antiguedad', [MaestroController::class, 'mostrarCalculoAntiguedad'])
        ->name('maestros.calcular-antiguedad');
    Route::post('/maestros/{maestro}/calcular-antiguedad', [MaestroController::class, 'calcularYGuardarAntiguedad'])
        ->name('maestros.calcular-antiguedad.guardar');
    Route::get('/maestros/{maestro}/historial-antiguedad', [MaestroController::class, 'mostrarHistorialAntiguedad'])
        ->name('maestros.historial-antiguedad');
    Route::delete('/maestros/{maestro}/eliminar-periodo', [MaestroController::class, 'eliminarPeriodoMaestro'])
        ->name('maestros.eliminar-periodo');
    Route::post('/maestros/{maestro}/actualizar-anio-ingreso', [MaestroController::class, 'actualizarAnioIngreso'])
        ->name('maestros.actualizar-anio-ingreso');
    
    // ===== RUTAS PARA HORARIOS =====
    Route::prefix('horarios')->group(function () {
        Route::get('/', [HorarioController::class, 'index'])->name('horarios.index');
        Route::get('/maestro/{maestroId}/formulario', [HorarioController::class, 'mostrarFormulario'])
            ->name('horarios.formulario');
        Route::post('/guardar', [HorarioController::class, 'guardarHorario'])
            ->name('horarios.guardar');
        Route::get('/maestro/{maestroId}/{periodoId?}', [HorarioController::class, 'verHorario'])
            ->name('horarios.ver');
        Route::get('/verificar/{maestroId}/{periodoId}', [HorarioController::class, 'verificarHorarios'])
            ->name('horarios.verificar');
        Route::post('/calcular-horas', [HorarioController::class, 'calcularHorasMaestro'])
            ->name('horarios.calcular-horas');
    });
    
    // ===== RUTAS PARA DOCUMENTOS =====
    Route::post('/maestros/{maestro}/subir-documentos', [DocumentoMaestroController::class, 'subirDocumentos'])
        ->name('maestros.subir-documentos');
    Route::get('/documentos/{documento}/ver', [DocumentoMaestroController::class, 'verDocumento'])
        ->name('documentos.ver');
    Route::get('/documentos/{documento}/descargar', [DocumentoMaestroController::class, 'descargarDocumento'])
        ->name('documentos.descargar');
});

// ==================== RUTAS ESPECÍFICAS CON PARÁMETROS ====================
// Estas rutas deben estar fuera del grupo auth para ser accesibles según parámetros
Route::get('/maestros.index', function () {
    return redirect()->route('maestros.index');
});

Route::prefix('maestros')->group(function () {
    Route::get('/{maestro}/documentos', [DocumentoMaestroController::class, 'mostrarDocumentos'])
        ->name('maestros.documentos');
    Route::get('/{maestroId}/documentos/json', [DocumentoMaestroController::class, 'mostrarDocumentosJson'])
        ->name('maestros.documentos.json');
    Route::post('/{maestroId}/documentos/subir', [DocumentoMaestroController::class, 'subirDocumentos'])
        ->name('maestros.documentos.subir');
});