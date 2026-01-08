<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Documentos - {{ $maestro->nombres }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0744b6ff;
            --secondary: #33CAE6;
            --light-bg: #F8F9FA;
        }
        
        .periodo-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .periodo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .periodo-card.actual {
            border-left: 4px solid var(--primary);
            background-color: rgba(7, 68, 182, 0.05);
        }
        
        .periodo-card.seleccionado {
            border: 2px solid var(--primary);
            background-color: rgba(7, 68, 182, 0.08);
        }
        
        .estadisticas-periodo {
            font-size: 0.85rem;
        }
        
        .badge-periodo {
            font-size: 0.75rem;
            padding: 3px 8px;
        }
        
        .documento-historial {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }
        
        .documento-historial:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <!-- Barra de navegación (igual que en revision_documentos) -->
    <!-- ... código de navbar ... -->
    
    <div class="container-fluid p-0">
        <div class="main-content p-4">
            <!-- Botones de navegación -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="{{ route('coordinaciones.index') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-arrow-left me-2"></i> Coordinaciones
                    </a>

                </div>
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Historial de Documentos
                    </h5>
                    <small class="text-muted">{{ $maestro->nombres }}</small>
                </div>
            </div>
            
            <!-- Estadísticas generales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalDocumentos }}</h3>
                            <p class="mb-0">Documentos Totales</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalAprobados }}</h3>
                            <p class="mb-0">Aprobados</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3>{{ $totalRechazados }}</h3>
                            <p class="mb-0">Rechazados</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h3>{{ $totalPendientes }}</h3>
                            <p class="mb-0">Pendientes</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Columna izquierda: Lista de períodos -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Períodos Disponibles
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            @forelse($periodosConDocumentos as $periodo)
                                <div class="periodo-card p-3 
                                    {{ $periodoActual && $periodo->id == $periodoActual->id ? 'actual' : '' }}
                                    {{ $periodoSeleccionado && $periodo->id == $periodoSeleccionado->id ? 'seleccionado' : '' }}"
                                    onclick="seleccionarPeriodo({{ $periodo->id }})">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $periodo->nombre }}</h6>
                                            <div class="estadisticas-periodo text-muted">
                                                <small>
                                                    {{ $periodo->fecha_inicio->format('M/Y') }} - 
                                                    {{ $periodo->fecha_fin->format('M/Y') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary badge-periodo">
                                                {{ $periodo->documentos_count }} docs
                                            </span>
                                            @if($periodoActual && $periodo->id == $periodoActual->id)
                                                <span class="badge bg-success badge-periodo mt-1">
                                                    Actual
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Mini estadísticas del período -->
                                    <div class="mt-2">
                                        @php
                                            $docsPeriodo = $periodo->documentos ?? collect();
                                            $aprobados = $docsPeriodo->where('estado', 'aprobado')->count();
                                            $rechazados = $docsPeriodo->where('estado', 'rechazado')->count();
                                            $pendientes = $docsPeriodo->where('estado', 'pendiente')->count();
                                        @endphp
                                        <div class="d-flex gap-2">
                                            <small class="text-success">
                                                <i class="fas fa-check"></i> {{ $aprobados }}
                                            </small>
                                            <small class="text-danger">
                                                <i class="fas fa-times"></i> {{ $rechazados }}
                                            </small>
                                            <small class="text-warning">
                                                <i class="fas fa-clock"></i> {{ $pendientes }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No hay períodos con documentos</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Columna derecha: Documentos del período seleccionado -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">
                                    @if($periodoSeleccionado)
                                        <i class="fas fa-file-alt me-2"></i>
                                        Documentos - {{ $periodoSeleccionado->nombre }}
                                    @else
                                        <i class="fas fa-info-circle me-2"></i>
                                        Selecciona un período para ver documentos
                                    @endif
                                </h6>
                                
                            </div>
                        </div>
                        <div class="card-body">
                            @if($periodoSeleccionado)
                                @if($documentosDelPeriodoSeleccionado->count() > 0)
                                    @foreach($documentosDelPeriodoSeleccionado as $documento)
                                        <div class="documento-historial">
                                            <div class="row align-items-center">
                                                <div class="col-md-4">
                                                    <strong>
                                                        {{ $tiposBase[$documento->tipo]['nombre'] ?? ucfirst($documento->tipo) }}
                                                    </strong>
                                                </div>
                                                <div class="col-md-3">
                                                    @switch($documento->estado)
                                                        @case('aprobado')
                                                            <span class="badge bg-success">Aprobado</span>
                                                            @break
                                                        @case('rechazado')
                                                            <span class="badge bg-danger">Rechazado</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-warning">Pendiente</span>
                                                    @endswitch
                                                </div>
                                                <div class="col-md-3">
                                                    <small class="text-muted">
                                                        {{ $documento->fecha_revision ? $documento->fecha_revision->format('d/m/Y') : 'No revisado' }}
                                                    </small>
                                                </div>
                                                <div class="col-md-2">
                                                    @if($documento->ruta_archivo)
                                                        <a href="{{ route('documentos.ver', $documento->id) }}" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($documento->observaciones_admin)
                                                <div class="mt-2 small text-muted">
                                                    <em>"{{ Str::limit($documento->observaciones_admin, 100) }}"</em>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No hay documentos en este período</p>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-mouse-pointer fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">Selecciona un período de la lista para ver los documentos</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function seleccionarPeriodo(periodoId) {
            // Agregar parámetro periodo_id a la URL actual
            const url = new URL(window.location.href);
            url.searchParams.set('periodo_id', periodoId);
            window.location.href = url.toString();
        }
        
        // Auto-seleccionar período actual si no hay ninguno seleccionado
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (!urlParams.has('periodo_id') && {{ $periodosConDocumentos->count() > 0 ? 'true' : 'false' }}) {
                // Seleccionar el primer período automáticamente
                const primerPeriodo = {{ $periodosConDocumentos->first()->id ?? 'null' }};
                if (primerPeriodo) {
                    setTimeout(() => {
                        seleccionarPeriodo(primerPeriodo);
                    }, 100);
                }
            }
        });
    </script>
</body>
</html>