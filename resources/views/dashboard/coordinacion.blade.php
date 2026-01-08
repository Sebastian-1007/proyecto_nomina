<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Coordinación | GEPROC GP</title>
    <!-- Tus estilos CSS existentes -->
</head>
<body>
    <!-- Incluir tu header/navbar existente -->
    
    <main class="container">
        <div class="welcome-section">
            <h1>Panel de Coordinación</h1>
            <p>Bienvenido/a, <strong>{{ auth()->user()->name }}</strong></p>
            <p>Coordinación: <strong>{{ $coordinacion->display_name ?? 'No asignada' }}</strong></p>
        </div>

        <!-- Estadísticas específicas de la coordinación -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Contratos Activos</h3>
                <p class="stat-number">24</p>
                <span class="stat-label">En tu coordinación</span>
            </div>
            
            <div class="stat-card">
                <h3>Contratos Completados</h3>
                <p class="stat-number">156</p>
                <span class="stat-label">Historial total</span>
            </div>
            
            <div class="stat-card">
                <h3>Contratos Pendientes</h3>
                <p class="stat-number">8</p>
                <span class="stat-label">Por revisar</span>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="quick-actions">
            <h2>Acciones Rápidas</h2>
            <div class="actions-grid">
                <a href="{{ route('contracts.create') }}" class="action-btn">
                    <i class="fas fa-file-contract"></i>
                    <span>Nuevo Contrato</span>
                </a>
                
                <a href="{{ route('contracts.index') }}" class="action-btn">
                    <i class="fas fa-search"></i>
                    <span>Buscar Contrato</span>
                </a>
                
                <a href="{{ route('profesores.index') }}" class="action-btn">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Gestionar Profesores</span>
                </a>
            </div>
        </div>
    </main>

    <!-- Tus scripts existentes -->
</body>
</html>