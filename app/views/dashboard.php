<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Dashboard - Sistema Edificio Inteligente'; ?></title>
    <link rel="stylesheet" href="/css/dashboard.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Header del dashboard -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Dashboard - Edificio Inteligente</h1>
                <span class="user-role"><?php echo ucfirst($user['role']); ?></span>
            </div>
            <div class="header-right">
                <span class="welcome-text">
                    Bienvenido, <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                </span>
                <a href="/logout" class="logout-btn">🚪 Cerrar Sesión</a>
            </div>
        </header>

        <!-- Contenido principal -->
        <main class="dashboard-main">
            <div class="dashboard-content">
                <h2>Panel de Control - <?php echo ucfirst($user['role']); ?></h2>

                <!-- Información de la sesión -->
                <div class="session-info">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Sesión iniciada:</strong> <?php echo date('d/m/Y H:i:s', $login_time); ?></p>
                    <p><strong>Rol:</strong> <?php echo ucfirst($user['role']); ?></p>
                </div>

                <!-- Contenido específico por rol -->
                <div class="role-content">
                    <?php switch ($user['role']):
                        case 'admin': ?>
                            <div class="admin-panel">
                                <h3>Panel de Administración</h3>
                                <div class="admin-options">
                                    <div class="option-card">
                                        <h4>Gestión de Usuarios</h4>
                                        <p>Administrar usuarios del sistema</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Configuración del Edificio</h4>
                                        <p>Configurar parámetros del edificio</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Reportes del Sistema</h4>
                                        <p>Generar reportes administrativos</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                </div>
                            </div>
                        <?php break;
                        case 'security': ?>
                            <div class="security-panel">
                                <h3>Panel de Seguridad</h3>
                                <div class="security-options">
                                    <div class="option-card">
                                        <h4>Monitoreo de Cámaras</h4>
                                        <p>Visualizar cámaras de seguridad</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Alarmas</h4>
                                        <p>Gestionar sistema de alarmas</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Control de Accesos</h4>
                                        <p>Monitorear entradas y salidas</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                </div>
                            </div>
                        <?php break;
                        case 'maintenance': ?>
                            <div class="maintenance-panel">
                                <h3>Panel de Mantenimiento</h3>
                                <div class="maintenance-options">
                                    <div class="option-card">
                                        <h4>Sistemas Eléctricos</h4>
                                        <p>Monitorear sistemas eléctricos</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Sistemas de Agua</h4>
                                        <p>Control de sistemas hidráulicos</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Climatización</h4>
                                        <p>Control de aire acondicionado</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Acceder</button>
                                    </div>
                                </div>
                            </div>
                        <?php break;
                        default: ?>
                            <div class="resident-panel">
                                <h3>Panel de Residente</h3>
                                <div class="resident-options">
                                    <div class="option-card">
                                        <h4>Anuncios</h4>
                                        <p>Ver anuncios de la administración</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Ver</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Reservas</h4>
                                        <p>Reservar áreas comunes</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Reservar</button>
                                    </div>
                                    <div class="option-card">
                                        <h4>Pagos</h4>
                                        <p>Consultar estado de pagos</p>
                                        <button onclick="alert('Funcionalidad en desarrollo')">Consultar</button>
                                    </div>
                                </div>
                            </div>
                    <?php endswitch; ?>
                </div>

                <!-- Estado del sistema -->
                <div class="system-status">
                    <h3>Estado del Sistema</h3>
                    <div class="status-grid">
                        <div class="status-item good">
                            <span class="status-label">Servidor:</span>
                            <span class="status-value">Online</span>
                        </div>
                        <div class="status-item good">
                            <span class="status-label">Base de Datos:</span>
                            <span class="status-value">Conectada</span>
                        </div>
                        <div class="status-item warning">
                            <span class="status-label">Usuarios Activos:</span>
                            <span class="status-value">1 conectado</span>
                        </div>
                        <div class="status-item good">
                            <span class="status-label">Última actualización:</span>
                            <span class="status-value"><?php echo date('H:i:s'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="/js/dashboard.js"></script>
</body>

</html>