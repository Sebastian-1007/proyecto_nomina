<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profesor | GEPROC GP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .profile {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .document-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .document-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            background: #f9f9f9;
        }
        
        .status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-aprobado {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-rechazado {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .status-pendiente {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .observaciones {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 14px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 2px;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        
        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- MENSAJES -->
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('warning'))
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- VERIFICACIÓN DE PERÍODO DE SUBIDA -->
        @php
            // Variables seguras para período
            $periodoSubida = $periodoSubida ?? \App\Models\Periodo::getPeriodoSubidaHabilitada();
            $hayPeriodoSubida = $periodoSubida ? true : false;
            $fechaFin = $periodoSubida ? \Carbon\Carbon::parse($periodoSubida->fecha_fin)->format('d/m/Y') : '';
            $fechaInicio = $periodoSubida ? \Carbon\Carbon::parse($periodoSubida->fecha_inicio)->format('d/m/Y') : '';
            $esPeriodoFuturo = $periodoSubida ? \Carbon\Carbon::now()->lt($periodoSubida->fecha_inicio) : false;
            
            // Variables seguras con valores por defecto
            $total = $estadisticas['total'] ?? 0;
            $aprobados = $estadisticas['aprobados'] ?? 0;
            $rechazados = $estadisticas['rechazados'] ?? 0;
            $porcentaje = $estadisticas['porcentaje'] ?? 0;
            
            // Colecciones seguras
            $docsRechazados = $documentosRechazados ?? collect([]);
            $docsAprobados = $documentosAprobados ?? collect([]);
            
            // Tipos de documentos seguros
            $tiposDoc = $tiposDocumentos ?? [];
            
            // Verificar que el maestro exista
            $maestroData = $maestro ?? null;
            
            // Historial de períodos (nuevo)
            $historialPeriodos = $historialPeriodos ?? collect([]);
        @endphp

        @if($hayPeriodoSubida)
            <div class="alert alert-success" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center;">
                    <i class="fas fa-calendar-check" style="font-size: 24px; margin-right: 15px;"></i>
                    <div>
                        <h4 style="margin: 0 0 5px 0; color: #155724;">
                            📅 Período de Subida Habilitado: {{ $periodoSubida->nombre }}
                        </h4>
                        @if($esPeriodoFuturo)
                            <p style="margin: 0; color: #155724;">
                                <strong>🔮 Período futuro:</strong> Inicia el {{ $fechaInicio }}
                            </p>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">
                                <i class="fas fa-info-circle"></i> 
                                Puedes subir documentos anticipadamente para prepararte.
                            </p>
                        @else
                            <p style="margin: 0; color: #155724;">
                                <strong>📝 Período vigente:</strong> Hasta el {{ $fechaFin }}
                            </p>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">
                                <i class="fas fa-info-circle"></i> 
                                Período activo para subir documentos.
                            </p>
                        @endif
                    </div>
                    <span style="margin-left: auto; background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold;">
                        <i class="fas fa-toggle-on"></i> SUBIDA ACTIVA
                    </span>
                </div>
            </div>
        @else
            <div class="alert alert-warning" style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center;">
                    <i class="fas fa-calendar-times" style="font-size: 24px; margin-right: 15px;"></i>
                    <div>
                        <h4 style="margin: 0 0 5px 0; color: #856404;">
                            ⚠️ Subida de Documentos Inactiva
                        </h4>
                        <p style="margin: 0; color: #856404;">
                            <strong>No hay ningún período habilitado para subir documentos.</strong>
                        </p>
                        <p style="margin: 5px 0 0 0; font-size: 14px;">
                            <i class="fas fa-info-circle"></i> 
                            Espera a que el administrador habilite un nuevo período académico.
                        </p>
                    </div>
                    <span style="margin-left: auto; background: #6c757d; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold;">
                        <i class="fas fa-toggle-off"></i> SUBIDA INACTIVA
                    </span>
                </div>
            </div>
        @endif

        <!-- HEADER -->
        <div class="header">
            <div>
                <h1 style="margin: 0; color: #0744b6ff;">Sistema GEPROC</h1>
                <p style="margin: 5px 0 0 0; color: #666;">Dashboard del Profesor</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background: #dc3545; color: white;">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </button>
            </form>
        </div>

        @if(!$maestroData)
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                No se encontró información del maestro. Contacta al administrador.
            </div>
        @else
            <!-- INFORMACIÓN DEL MAESTRO -->
            <div class="profile">
                <h2><i class="fas fa-user"></i> Información del Profesor</h2>
                <div style="margin-top: 15px;">
                    <p><strong>Nombre:</strong> {{ $maestroData->nombres }} {{ $maestroData->apellido_paterno }} {{ $maestroData->apellido_materno }}</p>
                    <p><strong>Email:</strong> {{ $maestroData->email }}</p>
                    <p><strong>Coordinación:</strong> {{ $maestroData->coordinacion->nombre ?? 'No asignada' }}</p>
                    <p><strong>ID:</strong> {{ $maestroData->id }}</p>
                    <p><strong>Fecha de registro:</strong> {{ $maestroData->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <!-- ESTADÍSTICAS -->
            <div class="stats">
                <div class="stat-card">
                    <h3 style="margin: 0 0 10px 0; color: #666;">Total Documentos</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #0744b6ff;">{{ $total }}</div>
                    <small style="color: #666;">en este período</small>
                </div>
                <div class="stat-card">
                    <h3 style="margin: 0 0 10px 0; color: #666;">Aprobados</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #28a745;">{{ $aprobados }}</div>
                    <small style="color: #666;">en este período</small>
                </div>
                <div class="stat-card">
                    <h3 style="margin: 0 0 10px 0; color: #666;">Rechazados</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #dc3545;">{{ $rechazados }}</div>
                    <small style="color: #666;">en este período</small>
                </div>
                <div class="stat-card">
                    <h3 style="margin: 0 0 10px 0; color: #666;">Progreso</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #ffc107;">{{ $porcentaje }}%</div>
                    <small style="color: #666;">del período actual</small>
                </div>
            </div>

            <!-- DOCUMENTOS RECHAZADOS -->
            @if($rechazados > 0)
            <div class="section" style="border-left: 5px solid #dc3545;">
                <h2 style="color: #dc3545; margin-top: 0;">
                    <i class="fas fa-exclamation-triangle"></i> Documentos Rechazados
                </h2>
                
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <strong>Tienes {{ $rechazados }} documento(s) rechazado(s) en este período</strong>
                    <p>Revisa las observaciones del administrador y vuelve a subir los documentos corregidos.</p>
                </div>

                <div class="document-grid">
                    @foreach($docsRechazados as $documento)
                    <div class="document-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 style="margin: 0;">
                                {{ $tiposDoc[$documento->tipo]['nombre'] ?? ucfirst(str_replace('_', ' ', $documento->tipo)) }}
                            </h4>
                            <span class="status status-rechazado">
                                <i class="fas fa-times-circle"></i> Rechazado
                            </span>
                        </div>
                        
                        <p><strong><i class="fas fa-file"></i> Archivo:</strong> {{ $documento->nombre_archivo }}</p>
                        <p><strong><i class="fas fa-calendar"></i> Subido:</strong> {{ $documento->created_at->format('d/m/Y H:i') }}</p>
                        
                        @if($documento->periodo)
                        <p><strong><i class="fas fa-calendar-alt"></i> Período:</strong> {{ $documento->periodo->nombre }}</p>
                        @endif
                        
                        @if($documento->revisadoPor)
                        <p><strong><i class="fas fa-user-check"></i> Revisado por:</strong> {{ $documento->revisadoPor->name }}</p>
                        @endif
                        
                        @if($documento->fecha_revision)
                        <p><strong><i class="fas fa-clock"></i> Fecha revisión:</strong> {{ $documento->fecha_revision->format('d/m/Y') }}</p>
                        @endif
                        
                        <!-- OBSERVACIONES DEL ADMINISTRADOR -->
                        @if($documento->observaciones_admin)
                        <div class="observaciones">
                            <strong><i class="fas fa-comment-dots"></i> Observaciones del Administrador:</strong><br>
                            {{ $documento->observaciones_admin }}
                        </div>
                        @endif
                        
                        <div style="margin-top: 15px; display: flex; gap: 5px;">
                            <a href="{{ route('documentos.ver', $documento->id) }}" 
                               class="btn btn-primary" target="_blank">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <a href="{{ route('documentos.descargar', $documento->id) }}" 
                               class="btn btn-success">
                                <i class="fas fa-download"></i> Descargar
                            </a>
                            <button type="button" class="btn btn-warning" onclick="scrollToUpload('{{ $documento->tipo }}')">
                                <i class="fas fa-upload"></i> Volver a Subir
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- DOCUMENTOS APROBADOS -->
            @if($aprobados > 0)
            <div class="section" style="border-left: 5px solid #28a745;">
                <h2 style="color: #28a745; margin-top: 0;">
                    <i class="fas fa-check-circle"></i> Documentos Aprobados
                </h2>
                
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Tienes {{ $aprobados }} documento(s) aprobado(s) en este período</strong>
                    <p>Tus documentos han sido revisados y aprobados por el administrador.</p>
                </div>

                <div class="document-grid">
                    @foreach($docsAprobados as $documento)
                    <div class="document-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 style="margin: 0;">
                                {{ $tiposDoc[$documento->tipo]['nombre'] ?? ucfirst(str_replace('_', ' ', $documento->tipo)) }}
                            </h4>
                            <span class="status status-aprobado">
                                <i class="fas fa-check-circle"></i> Aprobado
                            </span>
                        </div>
                        
                        <p><strong><i class="fas fa-file"></i> Archivo:</strong> {{ $documento->nombre_archivo }}</p>
                        <p><strong><i class="fas fa-calendar"></i> Subido:</strong> {{ $documento->created_at->format('d/m/Y') }}</p>
                        
                        @if($documento->periodo)
                        <p><strong><i class="fas fa-calendar-alt"></i> Período:</strong> {{ $documento->periodo->nombre }}</p>
                        @endif
                        
                        @if($documento->fecha_revision)
                        <p><strong><i class="fas fa-check-circle"></i> Aprobado el:</strong> {{ $documento->fecha_revision->format('d/m/Y') }}</p>
                        @endif
                        
                        @if($documento->revisadoPor)
                        <p><strong><i class="fas fa-user-check"></i> Aprobado por:</strong> {{ $documento->revisadoPor->name }}</p>
                        @endif
                        
                        <div style="margin-top: 10px; display: flex; gap: 5px;">
                            <a href="{{ route('documentos.ver', $documento->id) }}" 
                               class="btn btn-primary" target="_blank">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <a href="{{ route('documentos.descargar', $documento->id) }}" 
                               class="btn btn-success">
                                <i class="fas fa-download"></i> Descargar
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- TODOS LOS DOCUMENTOS REQUERIDOS PARA EL PERÍODO ACTUAL -->
            <div class="section" id="documentos">
                <h2 style="color: #0744b6ff; margin-top: 0;">
                    <i class="fas fa-list-alt"></i> Estado de Documentos - {{ $periodoSubida ? $periodoSubida->nombre : 'Sin período habilitado' }}
                </h2>
                
                @if($periodoSubida)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Documentos requeridos para el período: {{ $periodoSubida->nombre }}</strong>
                        <p>Todos los documentos deben ser subidos específicamente para este período académico.</p>
                    </div>
                @endif
                
                @if(count($tiposDoc) > 0)
                <div class="document-grid">
                    @foreach($tiposDoc as $tipo => $info)
                        @php
                            $nombre = $info['nombre'] ?? $info;
                            $icono = $info['icono'] ?? 'file';
                            
                            // SOLO BUSCAR DOCUMENTOS DEL PERIODO ACTUAL DE SUBIDA
                            $documento = null;
                            if ($periodoSubida) {
                                $documento = $maestroData->documentos
                                    ->where('tipo', $tipo)
                                    ->where('periodo_id', $periodoSubida->id)
                                    ->first();
                            }
                            $estado = $documento ? $documento->estado : 'pendiente';
                        @endphp
                        
                        <div class="document-card" style="border-left: 4px solid 
                            @if($estado == 'aprobado') #28a745
                            @elseif($estado == 'rechazado') #dc3545
                            @else #ffc107
                            @endif;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <h4 style="margin: 0;">
                                    <i class="fas fa-{{ $icono }}"></i> {{ $nombre }}
                                </h4>
                                <span class="status status-{{ $estado }}">
                                    @if($estado == 'aprobado')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($estado == 'rechazado')
                                        <i class="fas fa-times-circle"></i>
                                    @else
                                        <i class="fas fa-clock"></i>
                                    @endif
                                    {{ ucfirst($estado) }}
                                </span>
                            </div>
                            
                            @if($periodoSubida)
                                <p style="margin: 5px 0; font-size: 14px; color: #666;">
                                    <i class="fas fa-calendar-alt"></i> 
                                    <strong>Período:</strong> {{ $periodoSubida->nombre }}
                                </p>
                            @endif
                            
                            @if($documento)
                                <p><strong><i class="fas fa-file"></i> Archivo:</strong> {{ $documento->nombre_archivo }}</p>
                                <p><strong><i class="fas fa-calendar"></i> Subido:</strong> {{ $documento->created_at->format('d/m/Y H:i') }}</p>
                                
                                @if($estado == 'rechazado' && $documento->observaciones_admin)
                                    <div class="observaciones">
                                        <strong><i class="fas fa-comment-dots"></i> Observaciones:</strong><br>
                                        {{ $documento->observaciones_admin }}
                                    </div>
                                @endif
                                
                                <div style="margin-top: 10px; display: flex; gap: 5px;">
                                    <a href="{{ route('documentos.ver', $documento->id) }}" 
                                       class="btn btn-primary" target="_blank">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('documentos.descargar', $documento->id) }}" 
                                       class="btn btn-success">
                                        <i class="fas fa-download"></i> Descargar
                                    </a>
                                    <button type="button" class="btn btn-warning" onclick="scrollToUpload('{{ $tipo }}')">
                                        <i class="fas fa-upload"></i> Actualizar
                                    </button>
                                </div>
                            @else
                                <div style="text-align: center; padding: 20px 0;">
                                    <i class="fas fa-file-exclamation" style="font-size: 40px; color: #6c757d; margin-bottom: 10px;"></i>
                                    <p style="color: #6c757d; margin: 0;">
                                        <strong>Documento no subido</strong><br>
                                        Este documento es requerido
                                    </p>
                                    @if($periodoSubida)
                                        <p style="color: #6c757d; font-size: 14px; margin-top: 5px;">
                                            para el período: {{ $periodoSubida->nombre }}
                                        </p>
                                    @endif
                                </div>
                                @if($periodoSubida)
                                    <button type="button" class="btn btn-primary" onclick="scrollToUpload('{{ $tipo }}')" style="width: 100%;">
                                        <i class="fas fa-upload"></i> Subir Documento
                                    </button>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    No hay documentos configurados para tu coordinación.
                </div>
                @endif
            </div>

            <!-- FORMULARIO PARA SUBIR DOCUMENTOS -->
            <div class="section" id="upload-section">
                <h2 style="color: #0744b6ff; margin-top: 0;">
                    <i class="fas fa-upload"></i> Subir / Actualizar Documentos
                </h2>
                
                @if(!$periodoSubida)
                    <div class="alert alert-danger" style="text-align: center; padding: 30px;">
                        <i class="fas fa-lock fa-3x" style="margin-bottom: 20px; color: #dc3545;"></i>
                        <h3 style="color: #dc3545;">Subida Bloqueada</h3>
                        <p>La subida de documentos está temporalmente deshabilitada.</p>
                        <p><strong>No hay ningún período académico habilitado para subir documentos.</strong></p>
                        <p>Contacta al administrador del sistema para más información.</p>
                    </div>
                @else
                    <!-- MOSTRAR INFORMACIÓN DEL PERÍODO -->
                    <div class="alert alert-info" style="background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; padding: 15px; border-radius: 8px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h4 style="margin: 0 0 5px 0;"><i class="fas fa-info-circle"></i> Período de Subida: {{ $periodoSubida->nombre }}</h4>
                                <p style="margin: 0;">
                                    <strong>Fecha inicio:</strong> {{ $fechaInicio }} | 
                                    <strong>Fecha fin:</strong> {{ $fechaFin }}
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <span style="background: #17a2b8; color: white; padding: 5px 15px; border-radius: 20px;">
                                    <i class="fas fa-clock"></i> 
                                    @php
                                        $hoy = now();
                                        if ($hoy->lt($periodoSubida->fecha_inicio)) {
                                            echo "Inicia en " . \Carbon\Carbon::parse($periodoSubida->fecha_inicio)->diffForHumans();
                                        } else {
                                            echo "Finaliza en " . \Carbon\Carbon::parse($periodoSubida->fecha_fin)->diffForHumans();
                                        }
                                    @endphp
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    @if($rechazados > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>IMPORTANTE:</strong> Tienes {{ $rechazados }} documento(s) rechazado(s) en este período que necesitan corrección.
                    </div>
                    @endif

                    <!-- DOCUMENTOS REQUERIDOS -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Documentos requeridos para tu coordinación</strong>
                        <p>Debes subir <strong>TODOS los documentos</strong> para el período: <strong>{{ $periodoSubida->nombre }}</strong></p>
                        <p><i class="fas fa-exclamation-triangle"></i> Los documentos de períodos anteriores no cuentan para este período.</p>
                    </div>

                    <form action="{{ route('maestros.subir-documentos', $maestroData->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <input type="hidden" name="periodo_id" value="{{ $periodoSubida->id }}">
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                            @foreach($tiposDoc as $tipo => $info)
                                @php
                                    $nombre = $info['nombre'] ?? $info;
                                    // SOLO BUSCAR DOCUMENTOS DEL PERIODO ACTUAL
                                    $documentoExistente = $maestroData->documentos
                                        ->where('tipo', $tipo)
                                        ->where('periodo_id', $periodoSubida->id)
                                        ->first();
                                        
                                    $estado = $documentoExistente ? $documentoExistente->estado : 'pendiente';
                                @endphp
                                
                                <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; border: 1px solid #ddd;">
                                    <label style="display: block; margin-bottom: 10px; font-weight: bold;">
                                        <i class="fas fa-{{ $info['icono'] ?? 'file' }}"></i> {{ $nombre }}
                                    </label>
                                    
                                    <p style="margin: 0 0 10px 0; font-size: 14px; color: #666;">
                                        <i class="fas fa-calendar-alt"></i> 
                                        <strong>Período:</strong> {{ $periodoSubida->nombre }}
                                    </p>
                                    
                                    @if($documentoExistente)
                                        <div style="margin-bottom: 10px; padding: 10px; background: #fff; border-radius: 5px; border: 1px solid #eee;">
                                            <p style="margin: 0 0 5px 0; font-size: 14px; color: #666;">
                                                <strong><i class="fas fa-file"></i> Archivo actual:</strong> {{ $documentoExistente->nombre_archivo }}
                                            </p>
                                            <p style="margin: 0; font-size: 14px;">
                                                <span class="status status-{{ $estado }}" style="font-size: 12px;">
                                                    {{ ucfirst($estado) }}
                                                </span>
                                            </p>
                                            
                                            @if($estado == 'rechazado' && $documentoExistente->observaciones_admin)
                                                <div style="margin-top: 8px; padding: 8px; background: #fff3cd; border-radius: 5px; border: 1px solid #ffc107; font-size: 13px;">
                                                    <strong><i class="fas fa-comment-dots"></i> Observaciones:</strong><br>
                                                    {{ $documentoExistente->observaciones_admin }}
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div style="margin-bottom: 10px; padding: 10px; background: #fff3cd; border-radius: 5px; border: 1px solid #ffc107;">
                                            <i class="fas fa-exclamation-circle"></i>
                                            <strong>Este documento no ha sido subido para este período.</strong>
                                        </div>
                                    @endif
                                    
                                    <input type="file" 
                                           id="{{ $tipo }}" 
                                           name="{{ $tipo }}"
                                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">
                                        Formatos: PDF, Word, JPG, PNG (Máximo 10MB)
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn" style="background: #28a745; color: white; padding: 12px 25px; margin-top: 20px;">
                            <i class="fas fa-upload"></i> Subir TODOS los Documentos para {{ $periodoSubida->nombre }}
                        </button>
                    </form>
                @endif
            </div>
            
            <!-- HISTORIAL DE PERÍODOS ANTERIORES -->
            @if($historialPeriodos && $historialPeriodos->count() > 0)
            <div class="section">
                <h2 style="color: #6c757d; margin-top: 0;">
                    <i class="fas fa-history"></i> Historial de Períodos Anteriores
                </h2>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Estos son documentos que subiste en períodos anteriores. No cuentan para el período actual.
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px; margin-top: 15px;">
                    @foreach($historialPeriodos as $periodo)
                        @php
                            // Obtener documentos de este período anterior
                            $documentosPeriodo = $maestroData->documentos->where('periodo_id', $periodo->id);
                            $aprobadosPeriodo = $documentosPeriodo->where('estado', 'aprobado')->count();
                            $rechazadosPeriodo = $documentosPeriodo->where('estado', 'rechazado')->count();
                            $pendientesPeriodo = $documentosPeriodo->where('estado', 'pendiente')->count();
                        @endphp
                        
                        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <h4 style="margin: 0 0 10px 0; color: #6c757d;">
                                <i class="fas fa-calendar"></i> {{ $periodo->nombre }}
                            </h4>
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #6c757d;">
                                <i class="fas fa-calendar-alt"></i> 
                                {{ \Carbon\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($periodo->fecha_fin)->format('d/m/Y') }}
                            </p>
                            <p style="margin: 0 0 10px 0; font-size: 14px;">
                                <strong>Documentos subidos:</strong> {{ $documentosPeriodo->count() }}
                            </p>
                            <div style="display: flex; gap: 10px; font-size: 12px;">
                                @if($aprobadosPeriodo > 0)
                                    <span style="background: #d4edda; color: #155724; padding: 2px 8px; border-radius: 10px;">
                                        <i class="fas fa-check"></i> {{ $aprobadosPeriodo }} aprobados
                                    </span>
                                @endif
                                @if($pendientesPeriodo > 0)
                                    <span style="background: #fff3cd; color: #856404; padding: 2px 8px; border-radius: 10px;">
                                        <i class="fas fa-clock"></i> {{ $pendientesPeriodo }} pendientes
                                    </span>
                                @endif
                                @if($rechazadosPeriodo > 0)
                                    <span style="background: #f8d7da; color: #721c24; padding: 2px 8px; border-radius: 10px;">
                                        <i class="fas fa-times"></i> {{ $rechazadosPeriodo }} rechazados
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- MENSJAE IMPORTANTE SOBRE PERÍODOS -->
            @if($periodoSubida)
            <div class="section" style="background: #f8f9fa; border: 1px solid #dee2e6;">
                <h3 style="color: #0744b6ff; margin-top: 0;">
                    <i class="fas fa-info-circle"></i> Información Importante sobre Períodos
                </h3>
                <ul style="margin: 10px 0 0 0; padding-left: 20px; color: #666;">
                    <li>El período actual es: <strong>{{ $periodoSubida->nombre }}</strong></li>
                    <li>Debes subir <strong>TODOS los documentos</strong> para este período específico.</li>
                    <li>Los documentos de períodos anteriores <strong>no cuentan</strong> para este período.</li>
                    <li>Cuando el administrador habilite un nuevo período, deberás subir todos los documentos nuevamente.</li>
                    <li>Esta política asegura que tus documentos estén siempre actualizados para cada período académico.</li>
                </ul>
            </div>
            @endif
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validación de archivos
            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        if (file.size > 10 * 1024 * 1024) {
                            alert('El archivo no debe exceder los 10MB.');
                            this.value = '';
                            return;
                        }
                        
                        const validTypes = ['application/pdf', 'application/msword', 
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 
                                            'image/jpeg', 'image/jpg', 'image/png'];
                        if (!validTypes.includes(file.type)) {
                            alert('Formato no permitido. Solo PDF, Word (doc/docx), JPG y PNG.');
                            this.value = '';
                            return;
                        }
                    }
                });
            });

            const uploadForm = document.getElementById('uploadForm');
            if (uploadForm) {
                uploadForm.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo...';
                        submitBtn.disabled = true;
                        
                        const fileInputs = this.querySelectorAll('input[type="file"]');
                        let hasFile = false;
                        fileInputs.forEach(input => {
                            if (input.files.length > 0) {
                                hasFile = true;
                            }
                        });
                        
                        if (!hasFile) {
                            alert('Por favor, selecciona al menos un documento para subir.');
                            submitBtn.innerHTML = '<i class="fas fa-upload"></i> Subir Documentos Seleccionados';
                            submitBtn.disabled = false;
                            e.preventDefault();
                            return false;
                        }
                    }
                });
            }

            window.scrollToUpload = function(tipo) {
                const input = document.getElementById(tipo);
                if (input) {
                    const uploadSection = document.getElementById('upload-section');
                    if (uploadSection) {
                        uploadSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                    
                    setTimeout(() => {
                        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        input.focus();
                    }, 300);
                }
            };
        });
    </script>
</body>
</html>