<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completar Perfil | GEPROC GP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-color: #dee2e6;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .logout-btn {
            background-color: var(--danger-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }
        
        .welcome-section h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        
        .welcome-section p {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        
        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }
        
        .progress-bar::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 4px;
            background-color: var(--border-color);
            z-index: 1;
        }
        
        .progress-bar::after {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 0%;
            height: 4px;
            background-color: var(--primary-color);
            z-index: 2;
            transition: width 0.3s ease;
        }
        
        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 3;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            border: 3px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .step-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .progress-step.active .step-circle {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .progress-step.completed .step-circle {
            background-color: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .step-title {
            font-size: 1.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .required-field::after {
            content: ' *';
            color: var(--danger-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            background-color: white;
            cursor: pointer;
        }
        
        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .col-md-4, .col-md-6, .col-md-3 {
            padding: 0 10px;
            flex: 0 0 auto;
        }
        
        .col-md-4 {
            width: 33.333333%;
        }
        
        .col-md-6 {
            width: 50%;
        }
        
        .col-md-3 {
            width: 25%;
        }
        
        .mb-3 {
            margin-bottom: 1rem;
        }
        
        .mb-4 {
            margin-bottom: 1.5rem;
        }
        
        .form-text {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .btn-success {
            background-color: var(--success-color);
            color: white;
        }
        
        .btn-success:hover {
            background-color: #219653;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 5px;
            font-size: 0.875rem;
            color: var(--danger-color);
        }
        
        .is-invalid {
            border-color: var(--danger-color);
        }
        
        .is-invalid:focus {
            border-color: var(--danger-color);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .col-md-4, .col-md-6, .col-md-3 {
                width: 100%;
            }
            
            .btn-container {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="header">
            <div>
                <h1 style="color: var(--secondary-color);">GEPROC GP</h1>
                <p style="color: #6c757d;">Sistema de Gestión de Profesores</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </button>
            </form>
        </div>

        <!-- Formulario de registro por pasos -->
        <div class="form-container" id="registration-form">
            <div class="welcome-section">
                <h1>Completar Perfil del Profesor</h1>
                <p>Bienvenido/a, <strong id="user-name">{{ auth()->user()->name ?? 'Profesor' }}</strong></p>
                <p>Por favor, completa tu información para acceder al sistema</p>
            </div>

            <form action="{{ route('profesor.guardar-perfil') }}" method="POST" id="teacher-form">
                @csrf
                
                <div class="progress-bar" id="progress-bar">
                    <div class="progress-step active" id="step-1">
                        <div class="step-circle">1</div>
                        <span class="step-label">Información Personal</span>
                    </div>
                    <div class="progress-step" id="step-2">
                        <div class="step-circle">2</div>
                        <span class="step-label">Información de Contacto</span>
                    </div>
                    <div class="progress-step" id="step-3">
                        <div class="step-circle">3</div>
                        <span class="step-label">Documentos Oficiales</span>
                    </div>
                </div>

                <!-- Paso 1: Información Personal -->
                <div class="form-step active" id="form-step-1">
                    <h2 class="step-title"><i class="fas fa-user"></i> Información Personal</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombres" class="form-label required-field">Nombres</label>
                                <input type="text" class="form-control @error('nombres') is-invalid @enderror" 
                                       id="nombres" name="nombres" value="{{ old('nombres') }}" required>
                                @error('nombres')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_paterno" class="form-label required-field">Apellido Paterno</label>
                                <input type="text" class="form-control @error('apellido_paterno') is-invalid @enderror" 
                                       id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required>
                                @error('apellido_paterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apellido_materno" class="form-label">Apellido Materno</label>
                                <input type="text" class="form-control @error('apellido_materno') is-invalid @enderror" 
                                       id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno') }}">
                                @error('apellido_materno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label required-field">Fecha de Nacimiento</label>
                                <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                       id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                                @error('fecha_nacimiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edad" class="form-label required-field">Edad</label>
                                <input type="number" class="form-control @error('edad') is-invalid @enderror" 
                                       id="edad" name="edad" value="{{ old('edad') }}" min="18" max="100" required>
                                @error('edad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sexo" class="form-label">Sexo</label>
                                <select class="form-select @error('sexo') is-invalid @enderror" id="sexo" name="sexo">
                                    <option value="">Seleccionar sexo</option>
                                    <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                    <option value="Femenino" {{ old('sexo') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                </select>
                                @error('sexo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="estado_civil" class="form-label">Estado Civil</label>
                                <select class="form-select @error('estado_civil') is-invalid @enderror" id="estado_civil" name="estado_civil">
                                    <option value="">Seleccionar estado civil</option>
                                    <option value="Soltero" {{ old('estado_civil') == 'Soltero' ? 'selected' : '' }}>Soltero</option>
                                    <option value="Casado" {{ old('estado_civil') == 'Casado' ? 'selected' : '' }}>Casado</option>
                                    <option value="Divorciado" {{ old('estado_civil') == 'Divorciado' ? 'selected' : '' }}>Divorciado</option>
                                    <option value="Viudo" {{ old('estado_civil') == 'Viudo' ? 'selected' : '' }}>Viudo</option>
                                </select>
                                @error('estado_civil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="coordinacion_id" class="form-label required-field">Coordinación</label>
                                <select class="form-select @error('coordinacion_id') is-invalid @enderror" 
                                        id="coordinacion_id" name="coordinacion_id" required>
                                    <option value="">Seleccionar coordinación</option>
                                    @foreach($coordinaciones as $coordinacion)
                                        <option value="{{ $coordinacion->id }}" 
                                            {{ old('coordinacion_id') == $coordinacion->id ? 'selected' : '' }}>
                                            {{ $coordinacion->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('coordinacion_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="maximo_grado_academico" class="form-label required-field">Máximo Grado Académico</label>
                                <select class="form-select @error('maximo_grado_academico') is-invalid @enderror" 
                                        id="maximo_grado_academico" name="maximo_grado_academico" required>
                                    <option value="">Seleccionar grado académico</option>
                                    <option value="Licenciatura" {{ old('maximo_grado_academico') == 'Licenciatura' ? 'selected' : '' }}>Licenciatura</option>
                                    <option value="Especialidad" {{ old('maximo_grado_academico') == 'Especialidad' ? 'selected' : '' }}>Especialidad</option>
                                    <option value="Maestría" {{ old('maximo_grado_academico') == 'Maestría' ? 'selected' : '' }}>Maestría</option>
                                    <option value="Doctorado" {{ old('maximo_grado_academico') == 'Doctorado' ? 'selected' : '' }}>Doctorado</option>
                                </select>
                                @error('maximo_grado_academico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="anio_ingreso" class="form-label required-field">Año de Ingreso</label>
                                <input type="number" class="form-control @error('anio_ingreso') is-invalid @enderror" 
                                       id="anio_ingreso" name="anio_ingreso" value="{{ old('anio_ingreso') }}" 
                                       min="1950" max="2025" required>
                                @error('anio_ingreso')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="btn-container">
                        <div></div>
                        <button type="button" class="btn btn-primary" id="next-step-1">Siguiente</button>
                    </div>
                </div>

                <!-- Paso 2: Información de Contacto -->
                <div class="form-step" id="form-step-2">
                    <h2 class="step-title"><i class="fas fa-address-book"></i> Información de Contacto</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control @error('telefono') is-invalid @enderror" 
                                       id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 555-123-4567">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label required-field">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required placeholder="ejemplo@correo.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                  id="direccion" name="direccion" rows="3" placeholder="Dirección completa">{{ old('direccion') }}</textarea>
                        @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="btn-container">
                        <button type="button" class="btn btn-secondary" id="prev-step-2">Anterior</button>
                        <button type="button" class="btn btn-primary" id="next-step-2">Siguiente</button>
                    </div>
                </div>

                <!-- Paso 3: Documentos Oficiales -->
                <div class="form-step" id="form-step-3">
                    <h2 class="step-title"><i class="fas fa-id-card"></i> Documentos Oficiales</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rfc" class="form-label required-field">RFC</label>
                                <input type="text" class="form-control @error('rfc') is-invalid @enderror" 
                                       id="rfc" name="rfc" value="{{ old('rfc') }}" required 
                                       placeholder="Ej. ABC123456XYZ" maxlength="13" style="text-transform: uppercase;">
                                <small class="form-text text-muted">13 caracteres (letras y números)</small>
                                @error('rfc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="curp" class="form-label required-field">CURP</label>
                                <input type="text" class="form-control @error('curp') is-invalid @enderror" 
                                       id="curp" name="curp" value="{{ old('curp') }}" required 
                                       placeholder="Ej. ABC123456DEF78901" maxlength="18" style="text-transform: uppercase;">
                                <small class="form-text text-muted">18 caracteres</small>
                                @error('curp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="btn-container">
                        <button type="button" class="btn btn-secondary" id="prev-step-3">Anterior</button>
                        <button type="submit" class="btn btn-success" id="submit-form">
                            <i class="fas fa-check"></i> Finalizar Registro
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos del DOM
            const progressBar = document.getElementById('progress-bar');
            const progressSteps = document.querySelectorAll('.progress-step');
            const formSteps = document.querySelectorAll('.form-step');
            const teacherForm = document.getElementById('teacher-form');
            
            // Botones de navegación
            const nextStep1Btn = document.getElementById('next-step-1');
            const prevStep2Btn = document.getElementById('prev-step-2');
            const nextStep2Btn = document.getElementById('next-step-2');
            const prevStep3Btn = document.getElementById('prev-step-3');
            const submitBtn = document.getElementById('submit-form');
            
            // Variables de estado
            let currentStep = 1;
            const totalSteps = 3;
            
            // Configurar event listeners
            function setupEventListeners() {
                // Navegación entre pasos
                nextStep1Btn.addEventListener('click', () => goToStep(2));
                prevStep2Btn.addEventListener('click', () => goToStep(1));
                nextStep2Btn.addEventListener('click', () => goToStep(3));
                prevStep3Btn.addEventListener('click', () => goToStep(2));
                
                // Calcular edad automáticamente al cambiar fecha de nacimiento
                document.getElementById('fecha_nacimiento').addEventListener('change', calculateAge);
                
                // Convertir RFC y CURP a mayúsculas automáticamente
                document.getElementById('rfc').addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
                
                document.getElementById('curp').addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            }
            
            // Navegar a un paso específico
            function goToStep(step) {
                // Validar el paso actual antes de avanzar
                if (step > currentStep && !validateStep(currentStep)) {
                    return;
                }
                
                // Actualizar pasos
                currentStep = step;
                updateProgressBar();
                updateFormSteps();
            }
            
            // Actualizar la barra de progreso
            function updateProgressBar() {
                // Actualizar progreso visual
                const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
                progressBar.style.setProperty('--progress-width', `${progressPercentage}%`);
                
                // Actualizar estados de los pasos
                progressSteps.forEach((step, index) => {
                    if (index + 1 < currentStep) {
                        step.classList.add('completed');
                        step.classList.remove('active');
                    } else if (index + 1 === currentStep) {
                        step.classList.add('active');
                        step.classList.remove('completed');
                    } else {
                        step.classList.remove('active', 'completed');
                    }
                });
            }
            
            // Actualizar los pasos del formulario
            function updateFormSteps() {
                formSteps.forEach((step, index) => {
                    if (index + 1 === currentStep) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
            }
            
            // Validar el paso actual
            function validateStep(step) {
                let isValid = true;
                
                if (step === 1) {
                    // Validar campos del paso 1
                    const requiredFields = [
                        'nombres', 'apellido_paterno', 'fecha_nacimiento', 
                        'edad', 'coordinacion_id', 'maximo_grado_academico', 'anio_ingreso'
                    ];
                    
                    requiredFields.forEach(fieldName => {
                        const field = document.getElementById(fieldName);
                        if (!field.value || field.value.trim() === '') {
                            markInvalid(field, 'Este campo es obligatorio');
                            isValid = false;
                        } else {
                            markValid(field);
                        }
                    });
                    
                    // Validar edad específica
                    const edad = document.getElementById('edad');
                    if (edad.value && (edad.value < 18 || edad.value > 100)) {
                        markInvalid(edad, 'La edad debe estar entre 18 y 100 años');
                        isValid = false;
                    }
                    
                    // Validar año de ingreso
                    const anioIngreso = document.getElementById('anio_ingreso');
                    if (anioIngreso.value && (anioIngreso.value < 1950 || anioIngreso.value > 2025)) {
                        markInvalid(anioIngreso, 'El año de ingreso debe ser válido');
                        isValid = false;
                    }
                }
                
                if (step === 2) {
                    // Validar campos del paso 2
                    const email = document.getElementById('email');
                    
                    if (!email.value.trim()) {
                        markInvalid(email, 'Este campo es obligatorio');
                        isValid = false;
                    } else if (!isValidEmail(email.value)) {
                        markInvalid(email, 'Ingrese un email válido');
                        isValid = false;
                    } else {
                        markValid(email);
                    }
                }
                
                if (step === 3) {
                    // Validar campos del paso 3
                    const rfc = document.getElementById('rfc');
                    const curp = document.getElementById('curp');
                    
                    if (!rfc.value.trim()) {
                        markInvalid(rfc, 'Este campo es obligatorio');
                        isValid = false;
                    } else if (rfc.value.length !== 13) {
                        markInvalid(rfc, 'El RFC debe tener exactamente 13 caracteres');
                        isValid = false;
                    } else {
                        markValid(rfc);
                    }
                    
                    if (!curp.value.trim()) {
                        markInvalid(curp, 'Este campo es obligatorio');
                        isValid = false;
                    } else if (curp.value.length !== 18) {
                        markInvalid(curp, 'La CURP debe tener exactamente 18 caracteres');
                        isValid = false;
                    } else {
                        markValid(curp);
                    }
                }
                
                return isValid;
            }
            
            // Marcar campo como inválido
            function markInvalid(field, message) {
                field.classList.add('is-invalid');
                
                // Mostrar mensaje de error
                let feedback = field.nextElementSibling;
                if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    field.parentNode.appendChild(feedback);
                }
                feedback.textContent = message;
            }
            
            // Marcar campo como válido
            function markValid(field) {
                field.classList.remove('is-invalid');
                
                // Eliminar mensaje de error si existe
                const feedback = field.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.remove();
                }
            }
            
            // Validar formato de email
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }
            
            // Calcular edad a partir de la fecha de nacimiento
            function calculateAge() {
                const fechaNacimiento = document.getElementById('fecha_nacimiento');
                const edadField = document.getElementById('edad');
                
                if (fechaNacimiento.value) {
                    const birthDate = new Date(fechaNacimiento.value);
                    const today = new Date();
                    let age = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();
                    
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }
                    
                    edadField.value = age;
                }
            }
            
            // Manejar envío del formulario
            teacherForm.addEventListener('submit', function(e) {
                // Validar todos los pasos antes de enviar
                if (!validateStep(1) || !validateStep(2) || !validateStep(3)) {
                    e.preventDefault();
                    alert('Por favor, corrige los errores en el formulario antes de enviar.');
                    return;
                }
                
                // Mostrar indicador de carga
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
                submitBtn.disabled = true;
            });
            
            // Inicializar la aplicación
            setupEventListeners();
        });
    </script>
</body>
</html>