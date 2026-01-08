<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar Horario - {{ $maestro->nombre_completo }}</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    :root {
        --primary: #0744b6ff;
        --secondary: #33CAE6;
        --accent: #0744b6ff; /* Cambiado a azul */
        --light-bg: #F8F9FA;
        --border-color: #E9ECEF;
        --text-muted: #6C757D;
        --card-shadow: 0 2px 8px rgba(7, 68, 182, 0.08); /* Cambiado a azul */
        --transition: all 0.3s ease;
        --success-color: #28a745;
        --info-color: #17a2b8;
    }
    
    body { 
        background: white; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        color: #333; 
        line-height: 1.6;
        font-size: 0.9rem;
    }            
    
    /* ========== ESTILOS DE BARRA Y MENÚ ========== */
    
    /* Primera barra - Logo y título */
    .navbar-top { 
        background: white; 
        border-bottom: 1px solid var(--border-color);
        padding: 0.8rem 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    
    .navbar-top.scrolled {
        padding: 0.6rem 0;
        box-shadow: 0 5px 20px rgba(15, 126, 230, 0.15);
    }
    
    .navbar-brand { 
        color: var(--primary) !important; 
        font-weight: 600; 
        font-size: 1.4rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .navbar-brand::before {
        content: "";
        display: block;
        width: 6px;
        height: 28px;
        background: var(--primary);
        border-radius: 2px;
    }
    
    .logo-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .logo-img {
        height: 50px;
        width: auto;
        object-fit: contain;
    }
    
    /* Segunda barra - Menú */
    .navbar-menu { 
        background: var(--primary); 
        padding: 0.7rem 0;
        position: sticky;
        top: 68px;
        z-index: 999;
    }
    
    .navbar-menu .navbar-toggler {
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 0.25rem 0.5rem;
    }
    
    .navbar-menu .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    
    .navbar-menu .nav-link {
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9) !important;
        padding: 0.6rem 1.5rem !important;
        margin: 0 0.1rem;
        border-radius: 4px;
        transition: var(--transition);
        position: relative;
        font-size: 0.95rem;
    }
    
    .navbar-menu .nav-link:hover, 
    .navbar-menu .nav-link.active {
        color: white !important;
        background-color: rgba(255, 255, 255, 0.12);
    }
    
    .navbar-menu .nav-link::after {
        content: '';
        position: absolute;
        bottom: -7px;
        left: 50%;
        width: 0;
        height: 2px;
        background: white;
        transition: var(--transition);
        transform: translateX(-50%);
    }
    
    .navbar-menu .nav-link:hover::after, 
    .navbar-menu .nav-link.active::after {
        width: 60%;
    }
    
    /* Estilo para el botón de Cerrar Sesión en el menú */
    .navbar-menu .user-info-container {
        display: flex;
        align-items: center;
        margin-left: auto;
        gap: 15px;
    }
    
    .navbar-menu .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
    }
    
    .navbar-menu .user-name {
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
    }
    
    .navbar-menu .user-avatar {
        font-size: 1.3rem;
        color: rgba(255, 255, 255, 0.9);
    }
    
    .navbar-menu .logout-form {
        margin: 0;
    }
    
    .navbar-menu .logout-btn {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: rgba(255, 255, 255, 0.9);
        padding: 0.4rem 1rem;
        border-radius: 4px;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }
    
    .navbar-menu .logout-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-color: rgba(255, 255, 255, 0.6);
    }
    
    .navbar-menu .logout-btn:active {
        background: rgba(255, 255, 255, 0.2);
    }
    
    /* ========== ESTILOS COMPACTOS PARA EL CUERPO ========== */
    
    .container-fluid {
        padding: 1rem 0.5rem;
    }
    
    .card {
        border: none;
        box-shadow: var(--card-shadow);
        margin-bottom: 1rem;
    }
    
    .card-header {
        padding: 0.75rem 1rem;
        background-color: var(--primary);
        color: white;
        border-bottom: none;
    }
    
    .card-title {
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }
    
    .card-subtitle {
        font-size: 0.8rem;
        opacity: 0.9;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.4rem;
    }
    
    .form-control, .form-select {
        font-size: 0.85rem;
        padding: 0.4rem 0.75rem;
    }
    
    .btn {
        font-size: 0.85rem;
        padding: 0.4rem 0.75rem;
    }
    
    .btn-agregar-materia {
        background-color: var(--primary);
        color: white;
        border: none;
    }
    
    .btn-agregar-materia:hover {
        background-color: #0639a0;
    }
    
    .table-horarios {
        font-size: 0.8rem;
        margin-bottom: 0;
    }
    
    .table-horarios th {
        background-color: var(--primary);
        color: white;
        font-weight: 600;
        padding: 0.5rem;
        text-align: center;
    }
    
    .table-horarios td {
        padding: 0.4rem;
        vertical-align: middle;
        cursor: pointer;
        transition: var(--transition);
    }
    
    .hora-cell {
        min-height: 40px;
        text-align: center;
    }
    
    .hora-cell:hover {
        background-color: rgba(7, 68, 182, 0.05);
    }
    
    .hora-cell.ocupada {
        background-color: rgba(7, 68, 182, 0.1);
    }
    
    .materia-badge {
        display: inline-block;
        padding: 0.2rem 0.4rem;
        border-radius: 3px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
    }
    
    .color-1 { background-color: #0744b6; }
    .color-2 { background-color: #0d6efd; }
    .color-3 { background-color: #198754; }
    .color-4 { background-color: #0dcaf0; }
    .color-5 { background-color: #6f42c1; }
    .color-6 { background-color: #fd7e14; }
    .color-7 { background-color: #20c997; }
    .color-8 { background-color: #e83e8c; }
    
    .materia-item {
        border-left: 3px solid;
        margin-bottom: 0.5rem;
        cursor: pointer;
        transition: var(--transition);
    }
    
    .materia-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .materia-seleccionada {
        background-color: rgba(7, 68, 182, 0.05);
        border: 1px solid var(--primary);
    }
    
    .lista-materias-container {
        max-height: 150px;
        overflow-y: auto;
    }
    
    .resumen-horas .horas-totales {
        font-size: 1.2rem;
        font-weight: 700;
    }
    
    .alert {
        font-size: 0.85rem;
        padding: 0.75rem;
    }
    
    .alert-temporal {
        position: fixed;
        top: 120px;
        right: 20px;
        z-index: 1050;
        min-width: 300px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    
    .configuracion-aula-grupo {
        background-color: rgba(7, 68, 182, 0.03);
        padding: 0.75rem;
        border-radius: 5px;
        border: 1px solid rgba(7, 68, 182, 0.1);
    }
    
    .sin-periodo, .con-periodo {
        transition: var(--transition);
    }
    
    .badge-horario-lleno {
        background-color: var(--success-color);
    }
    
    .periodo-con-horario {
        font-weight: 600;
        color: var(--success-color);
    }
    
    .contador-horas {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.75rem;
        }
        
        .table-horarios th, 
        .table-horarios td {
            padding: 0.3rem;
        }
        
        .hora-cell {
            min-height: 35px;
        }
        
        .materia-badge {
            font-size: 0.7rem;
            padding: 0.15rem 0.3rem;
        }
    }
    </style>
</head>
<body>
    <!-- Primera barra - Logo y título -->
    <nav class="navbar navbar-expand-lg navbar-top">
        <div class="container">
            <div class="logo-container">
                <img src="{{ asset('img/logo_iufim.png') }}" alt="Logo" class="logo-img">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    Sistema GEPROC
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Segunda barra - Menú con información de usuario y cerrar sesión -->
    <nav class="navbar navbar-expand-lg navbar-menu">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('coordinaciones.*') ? 'active' : '' }}" href="{{ route('coordinaciones.index') }}">Coordinaciones</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('maestros.*') ? 'active' : '' }}" href="{{ route('maestros.index') }}">Maestros</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contratos.*') ? 'active' : '' }}" href="">Contratos</a></li>
                    <li class="nav-item"><a class="nav-link" href="">Accesos</a></li>
                </ul>
                
                <!-- Información de usuario y cerrar sesión -->
                <div class="user-info-container">
                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <div class="user-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- CUERPO COMPACTO DEL FORMULARIO -->
    <div class="container-fluid py-3">
        <div class="row">
            <div class="col-md-12">
                
                    <p><strong>Nombre completo:</strong> {{ $maestro->nombres }} {{ $maestro->apellido_paterno }} {{ $maestro->apellido_materno }}</p>
                    <form action="{{ route('horarios.guardar') }}" method="POST" id="formHorario">
                        @csrf
                        <div class="card-body">
                            <input type="hidden" name="maestro_id" value="{{ $maestro->id }}">
                            
                            <!-- Mostrar mensajes de éxito/error -->
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Selección de Periodo -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="periodo_id" class="form-label">Período Académico *</label>
                                    <select name="periodo_id" id="periodo_id" class="form-select" required>
                                        <option value="">Seleccionar Período</option>
                                        @foreach($periodos as $periodo)
                                            <option value="{{ $periodo->id }}" 
                                                {{ ($periodoId ?? '') == $periodo->id ? 'selected' : '' }}
                                                class="{{ isset($periodosConHorario) && in_array($periodo->id, $periodosConHorario) ? 'periodo-con-horario' : '' }}">
                                                {{ $periodo->nombre }} ({{ $periodo->codigo }})
                                                @if(isset($periodosConHorario) && in_array($periodo->id, $periodosConHorario))
                                                    ✅ 
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        <span class="badge badge-horario-lleno">✅</span> Periodos con horario ingresado
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Agregar Materias</label>
                                    <div class="input-group">
                                        <input type="text" id="input-nueva-materia" class="form-control" placeholder="Escribir nombre de la materia...">
                                        <button type="button" class="btn btn-agregar-materia" id="btn-agregar-materia">
                                            ➕ Agregar
                                        </button>
                                    </div>
                                    <div class="form-text">Escribe materias y luego selecciona en las celdas</div>
                                </div>
                            </div>

                            <!-- Mensaje cuando NO hay periodo seleccionado -->
                            <div id="sin-periodo" class="sin-periodo">
                                <h5>📋 Primero selecciona un periodo académico</h5>
                                <p class="mb-0">Selecciona un período de la lista para comenzar a ingresar el horario.</p>
                            </div>

                            <!-- Contenido cuando SÍ hay periodo seleccionado -->
                            <div id="con-periodo" class="con-periodo">
                                <!-- Configuración de Aula y Grupo -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="configuracion-aula-grupo">
                                            <h6 class="mb-2">🏫 Configuración de Aula y Grupo</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="aula-global" class="form-label">Aula (para todas las materias)</label>
                                                    <input type="text" class="form-control" id="aula-global" value="{{ isset($horariosExistentes[0]) ? $horariosExistentes[0]->aula : 'AULA TLAXCALA' }}" placeholder="Ej: AULA 101">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="grupo-global" class="form-label">Grupo (para todas las materias)</label>
                                                    <input type="text" class="form-control" id="grupo-global" value="{{ isset($horariosExistentes[0]) ? $horariosExistentes[0]->grupo : 'GRUPO UNO' }}" placeholder="Ej: GRUPO A">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lista de Materias Seleccionadas -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-primary text-white py-2">
                                                <h6 class="mb-0">
                                                    📚 Materias Agregadas 
                                                    <span class="badge bg-warning" id="contador-materias">0</span>
                                                </h6>
                                            </div>
                                            <div class="card-body p-2">
                                                <div id="lista-materias" class="lista-materias-container">
                                                    <p class="text-muted mb-0 text-center" id="sin-materias">
                                                        No hay materias agregadas. Escribe materias para comenzar.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tabla de Horarios -->
                                <div class="table-responsive mb-3">
                                    <table class="table table-bordered table-hover table-horarios">
                                        <thead>
                                            <tr>
                                                <th style="width: 15%">Horario</th>
                                                <th style="width: 17%">Lunes</th>
                                                <th style="width: 17%">Martes</th>
                                                <th style="width: 17%">Miércoles</th>
                                                <th style="width: 17%">Jueves</th>
                                                <th style="width: 17%">Viernes</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabla-horarios-body">
                                            @php
                                                $horasDisponibles = ['7-8', '8-9', '9-10', '10-11', '11-12', '12-13', '13-14', '14-15', '15-16', '16-17', '17-18'];
                                                $diasSemana = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'];
                                            @endphp

                                            @foreach($horasDisponibles as $hora)
                                                <tr>
                                                    <td class="fw-bold text-center bg-light">{{ $hora }}</td>
                                                    @foreach($diasSemana as $dia)
                                                        @php
                                                            $claseEnEstaHora = collect($horarioCompleto[$dia] ?? [])
                                                                ->firstWhere('horario', $hora);
                                                        @endphp
                                                        <td class="hora-cell {{ $claseEnEstaHora ? 'ocupada celda-con-materia' : 'vacia' }}" 
                                                            data-hora="{{ $hora }}" 
                                                            data-dia="{{ $dia }}"
                                                            onclick="asignarMateriaACelda(this)">
                                                            @if($claseEnEstaHora)
                                                                <span class="materia-badge color-{{ $materiasColores[$claseEnEstaHora->materia_nombre] ?? 1 }}">
                                                                    {{ substr($claseEnEstaHora->materia_nombre, 0, 3) }}
                                                                </span>
                                                            @else
                                                                <small class="text-muted">Disponible</small>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Resumen de Horas -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="card resumen-horas border-0 shadow-sm">
                                            <div class="card-header bg-primary text-white py-2">
                                                <h6 class="mb-0">📊 Resumen de Horas por Día</h6>
                                            </div>
                                            <div class="card-body p-2">
                                                <div class="row text-center">
                                                    @php
                                                        $horasPorDia = [
                                                            'Lunes' => 0,
                                                            'Martes' => 0,
                                                            'Miercoles' => 0,
                                                            'Jueves' => 0,
                                                            'Viernes' => 0
                                                        ];
                                                        
                                                        foreach($horariosExistentes as $horario) {
                                                            if(isset($horasPorDia[$horario->dia])) {
                                                                $horasPorDia[$horario->dia]++;
                                                            }
                                                        }
                                                        
                                                        $totalSemanal = array_sum($horasPorDia);
                                                    @endphp
                                                    <div class="col">
                                                        <small>Lunes</small>
                                                        <div id="horas-lunes" class="horas-totales">{{ $horasPorDia['Lunes'] }}</div>
                                                    </div>
                                                    <div class="col">
                                                        <small>Martes</small>
                                                        <div id="horas-martes" class="horas-totales">{{ $horasPorDia['Martes'] }}</div>
                                                    </div>
                                                    <div class="col">
                                                        <small>Miércoles</small>
                                                        <div id="horas-miercoles" class="horas-totales">{{ $horasPorDia['Miercoles'] }}</div>
                                                    </div>
                                                    <div class="col">
                                                        <small>Jueves</small>
                                                        <div id="horas-jueves" class="horas-totales">{{ $horasPorDia['Jueves'] }}</div>
                                                    </div>
                                                    <div class="col">
                                                        <small>Viernes</small>
                                                        <div id="horas-viernes" class="horas-totales">{{ $horasPorDia['Viernes'] }}</div>
                                                    </div>
                                                    <div class="col-12 mt-2 pt-2 border-top">
                                                        <small>Total Semanal de Horas Clase</small>
                                                        <div id="total-semanal" class="horas-totales {{ $totalSemanal > 0 ? 'text-success' : 'text-danger' }}">{{ $totalSemanal }} hrs</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campos ocultos para enviar datos -->
                                <div id="hidden-fields-container">
                                    @if(isset($horariosExistentes) && count($horariosExistentes) > 0)
                                        @foreach($horariosExistentes as $index => $horario)
                                            <input type="hidden" name="clases[{{ $index }}][materia_nombre]" value="{{ $horario->materia_nombre }}">
                                            <input type="hidden" name="clases[{{ $index }}][dia]" value="{{ $horario->dia }}">
                                            <input type="hidden" name="clases[{{ $index }}][horario]" value="{{ $horario->horario }}">
                                            <input type="hidden" name="clases[{{ $index }}][aula]" value="{{ $horario->aula }}">
                                            <input type="hidden" name="clases[{{ $index }}][grupo]" value="{{ $horario->grupo }}">
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-light py-2">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('horarios.index') }}" class="btn btn-secondary btn-sm">
                                    ← Volver
                                </a>
                                <div>
                                    <button type="button" id="btn-limpiar-todo" class="btn btn-outline-secondary btn-sm me-2">
                                        🗑️ Limpiar
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        💾 Guardar Horario
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Variables globales
    let materiasSeleccionadas = @json($materiasExistentes ?? []);
    let horariosSeleccionados = @json($horariosExistentesFormatted ?? []);
    let siguienteColor = {{ $siguienteColor ?? 1 }};
    let siguienteId = {{ $siguienteId ?? 1 }};
    let materiaActiva = null;
    const horasDisponibles = ['7-8', '8-9', '9-10', '10-11', '11-12', '12-13', '13-14', '14-15', '15-16', '16-17', '17-18'];
    const diasSemana = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'];
    const coloresDisponibles = 8;

    const horariosExistentes = @json($horariosExistentes ?? []);
    const periodoSeleccionado = @json($periodoId ?? null);
    const maestroId = @json($maestro->id);
    const STORAGE_KEY = `horario_maestro_${maestroId}`;

    document.addEventListener('DOMContentLoaded', function() {
        toggleContenidoPeriodo();
        actualizarListaMaterias();
    });

    // ➕ Función para agregar nueva materia
    document.getElementById('btn-agregar-materia').addEventListener('click', function() {
        const input = document.getElementById('input-nueva-materia');
        const nombreMateria = input.value.trim();

        if (!nombreMateria) {
            mostrarAlerta('⚠️ Escribe un nombre de materia antes de agregar.', 'warning');
            return;
        }

        const existe = materiasSeleccionadas.some(m => m.nombre.toLowerCase() === nombreMateria.toLowerCase());
        if (existe) {
            mostrarAlerta('❌ Esta materia ya está agregada.', 'danger');
            input.value = '';
            return;
        }

        const colorAsignado = siguienteColor;
        siguienteColor = (siguienteColor % 8) + 1;

        const nuevaMateria = {
            id: siguienteId++,
            nombre: nombreMateria,
            color: colorAsignado
        };

        materiasSeleccionadas.push(nuevaMateria);
        materiaActiva = nuevaMateria;

        input.value = '';
        actualizarListaMaterias();
        guardarEnLocalStorage();
        mostrarAlerta(`✅ Materia "${nombreMateria}" agregada correctamente.`, 'success');
    });

    // Mostrar/ocultar contenido según periodo
    function toggleContenidoPeriodo() {
        const periodoSelect = document.getElementById('periodo_id');
        const sinPeriodo = document.getElementById('sin-periodo');
        const conPeriodo = document.getElementById('con-periodo');
        
        if (periodoSelect.value) {
            sinPeriodo.style.display = 'none';
            conPeriodo.style.display = 'block';
        } else {
            sinPeriodo.style.display = 'block';
            conPeriodo.style.display = 'none';
        }
    }

    // Actualizar lista de materias
    function actualizarListaMaterias() {
        const listaContainer = document.getElementById('lista-materias');
        const contador = document.getElementById('contador-materias');
        const sinMaterias = document.getElementById('sin-materias');

        contador.textContent = materiasSeleccionadas.length;

        if (materiasSeleccionadas.length === 0) {
            if (sinMaterias) sinMaterias.style.display = 'block';
            listaContainer.innerHTML = `<p class="text-muted mb-0 text-center" id="sin-materias">No hay materias agregadas. Escribe materias para comenzar.</p>`;
            materiaActiva = null;
            return;
        }

        if (sinMaterias) sinMaterias.style.display = 'none';
        listaContainer.innerHTML = '';

        const materiasOrdenadas = [...materiasSeleccionadas].sort((a, b) => a.id - b.id);

        materiasOrdenadas.forEach((materia) => {
            const esActiva = materiaActiva && materiaActiva.id === materia.id;
            const horariosMateria = horariosSeleccionados.filter(h => h.materia_id === materia.id).length;

            const div = document.createElement('div');
            div.className = `card materia-item ${esActiva ? 'materia-seleccionada' : ''}`;
            div.style.borderLeftColor = `#${getColorHex(materia.color)}`;
            div.style.marginBottom = '8px';
            div.onclick = () => seleccionarMateria(materia.id);

            div.innerHTML = `
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <span class="badge materia-badge color-${materia.color} me-2">${materia.nombre.substring(0,3).toUpperCase()}</span>
                            <small class="fw-bold">${materia.nombre}</small><br>
                            <small class="contador-horas">${horariosMateria} hora(s) asignada(s)</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar materia">✕</button>
                    </div>
                </div>
            `;

            div.querySelector('button').addEventListener('click', (e) => {
                e.stopPropagation();
                eliminarMateria(materia.id);
            });

            listaContainer.appendChild(div);
        });
    }

    function getColorHex(colorIndex) {
        const colores = ['0744b6', '0d6efd', '198754', '0dcaf0', '6f42c1', 'fd7e14', '20c997', 'e83e8c'];
        return colores[colorIndex - 1] || '0744b6';
    }

    function seleccionarMateria(materiaId) {
        materiaActiva = materiasSeleccionadas.find(m => m.id === materiaId);
        if (!materiaActiva) {
            mostrarAlerta('❌ Error: Materia no encontrada', 'danger');
            return;
        }
        actualizarListaMaterias();
        mostrarAlerta(`🔵 Materia "<strong>${materiaActiva.nombre}</strong>" seleccionada. Haz clic en las celdas de la tabla para asignarla.`, 'info');
    }

    function eliminarMateria(materiaId) {
        const materia = materiasSeleccionadas.find(m => m.id === materiaId);
        const horariosMateria = horariosSeleccionados.filter(h => h.materia_id === materiaId).length;
        
        if (!confirm(`¿Eliminar la materia "${materia.nombre}"? Se eliminarán ${horariosMateria} horario(s) asignado(s).`)) return;

        materiasSeleccionadas = materiasSeleccionadas.filter(m => m.id !== materiaId);
        if (materiaActiva && materiaActiva.id === materiaId) materiaActiva = null;
        horariosSeleccionados = horariosSeleccionados.filter(h => h.materia_id !== materiaId);

        document.querySelectorAll('.hora-cell').forEach(celda => {
            if (celda.textContent.includes(materia.nombre.substring(0, 3).toUpperCase())) {
                celda.innerHTML = '<small class="text-muted">Disponible</small>';
                celda.classList.remove('ocupada', 'celda-con-materia');
                celda.classList.add('vacia');
            }
        });

        actualizarListaMaterias();
        actualizarResumenHoras();
        actualizarCamposOcultos();
        guardarEnLocalStorage();
        mostrarAlerta(`🗑️ Materia "${materia.nombre}" eliminada correctamente`, 'success');
    }

    function asignarMateriaACelda(celda) {
        if (!materiaActiva) {
            mostrarAlerta('⚠️ Primero selecciona una materia de la lista', 'warning');
            return;
        }

        const hora = celda.dataset.hora;
        const dia = celda.dataset.dia;
        const materiaExistente = horariosSeleccionados.find(h => h.dia === dia && h.horario === hora);

        if (materiaExistente) {
            if (!confirm(`⚠️ Esta celda ya tiene la materia "${materiaExistente.materia_nombre}". Reemplazar?`)) return;
            eliminarHorario(dia, hora);
        }

        actualizarCeldaConMateria(celda, materiaActiva);
        guardarHorario(materiaActiva.id, materiaActiva.nombre, materiaActiva.color, dia, hora);

        actualizarResumenHoras();
        actualizarCamposOcultos();
        actualizarListaMaterias();
        guardarEnLocalStorage();
        mostrarAlerta(`✅ Materia "${materiaActiva.nombre}" asignada a ${dia} ${hora}`, 'success');
    }

    function actualizarCeldaConMateria(celda, materia) {
        celda.innerHTML = `<span class="materia-badge color-${materia.color}">${materia.nombre.substring(0,3).toUpperCase()}</span>`;
        celda.classList.remove('vacia');
        celda.classList.add('ocupada','celda-con-materia');
        celda.title = `${materia.nombre} - ${celda.dataset.dia} ${celda.dataset.hora}`;
    }

    function guardarHorario(materiaId, materiaNombre, materiaColor, dia, horario) {
        const clave = `${materiaId}_${dia}_${horario}`;
        const aula = document.getElementById('aula-global').value || 'AULA TLAXCALA';
        const grupo = document.getElementById('grupo-global').value || 'GRUPO UNO';

        horariosSeleccionados = horariosSeleccionados.filter(h => !(h.dia === dia && h.horario === horario));

        horariosSeleccionados.push({
            clave,
            materia_id: materiaId,
            materia_nombre: materiaNombre,
            materia_color: materiaColor,
            dia,
            horario,
            aula,
            grupo
        });
    }

    function eliminarHorario(dia, horario) {
        horariosSeleccionados = horariosSeleccionados.filter(h => !(h.dia === dia && h.horario === horario));
        document.querySelectorAll(`.hora-cell[data-dia="${dia}"][data-hora="${horario}"]`).forEach(celda => {
            celda.innerHTML = '<small class="text-muted">Disponible</small>';
            celda.classList.remove('ocupada', 'celda-con-materia');
            celda.classList.add('vacia');
            celda.title = `Haz clic para asignar materia (${dia} ${horario})`;
        });
    }

    function actualizarResumenHoras() {
        const horasPorDia = { 'Lunes':0,'Martes':0,'Miercoles':0,'Jueves':0,'Viernes':0 };
        horariosSeleccionados.forEach(h => { if(horasPorDia[h.dia]!==undefined) horasPorDia[h.dia]++; });

        diasSemana.forEach(dia => {
            const el = document.getElementById(`horas-${dia.toLowerCase()}`);
            if(el) el.textContent = horasPorDia[dia];
        });

        const totalHoras = Object.values(horasPorDia).reduce((a,b)=>a+b,0);
        const totalEl = document.getElementById('total-semanal');
        if(totalEl) {
            totalEl.textContent = `${totalHoras} hrs`;
            totalEl.className = `horas-totales ${totalHoras>0?'text-success':'text-danger'}`;
        }
    }

    function actualizarCamposOcultos() {
        const container = document.getElementById('hidden-fields-container');
        container.innerHTML = '';
        horariosSeleccionados.forEach((h,i) => {
            container.innerHTML += `
                <input type="hidden" name="clases[${i}][materia_nombre]" value="${h.materia_nombre}">
                <input type="hidden" name="clases[${i}][dia]" value="${h.dia}">
                <input type="hidden" name="clases[${i}][horario]" value="${h.horario}">
                <input type="hidden" name="clases[${i}][aula]" value="${h.aula}">
                <input type="hidden" name="clases[${i}][grupo]" value="${h.grupo}">
            `;
        });
    }

    function guardarEnLocalStorage() {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({
            materiasSeleccionadas,
            horariosSeleccionados,
            siguienteColor,
            siguienteId,
            aulaGlobal: document.getElementById('aula-global').value,
            grupoGlobal: document.getElementById('grupo-global').value,
            periodoId: document.getElementById('periodo_id').value
        }));
    }

    function limpiarLocalStorage() { localStorage.removeItem(STORAGE_KEY); }

    function mostrarAlerta(mensaje, tipo='info') {
        const alerta = document.createElement('div');
        alerta.className = `alert alert-${tipo} alert-dismissible fade show alert-temporal`;
        alerta.innerHTML = `${mensaje}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.querySelector('.card-body').insertBefore(alerta, document.querySelector('.card-body').firstChild);
        setTimeout(()=>{ if(alerta.parentNode) alerta.remove(); },5000);
    }

    // Enter para agregar materia
    document.getElementById('input-nueva-materia').addEventListener('keypress', function(e) {
        if(e.key==='Enter'){ e.preventDefault(); document.getElementById('btn-agregar-materia').click(); }
    });

    // Limpiar todo
    document.getElementById('btn-limpiar-todo').addEventListener('click', function() {
        if(!confirm('¿Limpiar todas las materias y horarios?')) return;
        materiasSeleccionadas=[]; horariosSeleccionados=[]; siguienteColor=1; siguienteId=1; materiaActiva=null;
        document.querySelectorAll('.hora-cell').forEach(c=>{ c.innerHTML='<small class="text-muted">Disponible</small>'; c.classList.remove('ocupada','celda-con-materia'); c.classList.add('vacia'); });
        actualizarListaMaterias(); actualizarResumenHoras(); actualizarCamposOcultos(); guardarEnLocalStorage();
        mostrarAlerta('🧹 Todos los datos han sido limpiados correctamente','success');
    });

    // Cambio de periodo
    document.getElementById('periodo_id').addEventListener('change', function() {
        toggleContenidoPeriodo(); guardarEnLocalStorage();
        if(this.value){ const url = new URL(window.location.href); url.searchParams.set('periodo_id',this.value); window.location.href=url.toString(); }
    });

    // Cambios en aula y grupo
    document.getElementById('aula-global').addEventListener('change',guardarEnLocalStorage);
    document.getElementById('grupo-global').addEventListener('change',guardarEnLocalStorage);

    // Validación al enviar formulario
    document.getElementById('formHorario').addEventListener('submit', function(e){
        if(!document.getElementById('periodo_id').value){ e.preventDefault(); mostrarAlerta('⚠️ Debes seleccionar un periodo académico','danger'); return false; }
        if(materiasSeleccionadas.length===0){ e.preventDefault(); mostrarAlerta('⚠️ Debes agregar al menos una materia','danger'); return false; }
        if(horariosSeleccionados.length===0){ e.preventDefault(); mostrarAlerta('⚠️ Debes asignar al menos un horario','danger'); return false; }

        if(!confirm(`¿Guardar el horario con ${materiasSeleccionadas.length} materias y ${horariosSeleccionados.length} horario(s)?`)) { e.preventDefault(); return false; }
    });

    // Asignación de materia al hacer clic en la tabla
    document.querySelectorAll('.hora-cell').forEach(celda => {
        celda.addEventListener('click', ()=>asignarMateriaACelda(celda));
    });

    // Cargar de localStorage si existe
    const datosGuardados = JSON.parse(localStorage.getItem(STORAGE_KEY)||'null');
    if(datosGuardados){
        materiasSeleccionadas = datosGuardados.materiasSeleccionadas || materiasSeleccionadas;
        horariosSeleccionados = datosGuardados.horariosSeleccionados || horariosSeleccionados;
        siguienteColor = datosGuardados.siguienteColor || siguienteColor;
        siguienteId = datosGuardados.siguienteId || siguienteId;
        actualizarListaMaterias(); actualizarResumenHoras(); actualizarCamposOcultos();
    }
</script>

</body>
</html>