<style>
    :root {
        --primary-color: #1a365d;
        --secondary-color: #2d6bcb;
        --accent-color: #00b4d8;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --gray-light: #e9ecef;
        --gray-medium: #adb5bd;
        --success-color: #28a745;
        --danger-color: #dc3545;
        --warning-color: #ffc107;
        --border-radius: 8px;
        --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }
    
    .dashboard-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
        margin-top: 20px;
        animation: fadeIn 0.5s ease;
    }
    
    .dashboard-header {
        border-bottom: 2px solid var(--gray-light);
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    
    .dashboard-header h1 {
        color: var(--primary-color);
        font-size: 2.2rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .dashboard-header h1::before {
        content: '📊';
        font-size: 2rem;
    }
    
    .welcome-message {
        font-size: 1.1rem;
        color: var(--dark-color);
        background-color: #f0f7ff;
        padding: 15px 20px;
        border-radius: var(--border-radius);
        border-left: 4px solid var(--accent-color);
        margin-bottom: 20px;
    }
    
    .welcome-message strong {
        color: var(--secondary-color);
        font-weight: 600;
    }
    
    .instruction-text {
        color: var(--gray-medium);
        font-size: 0.95rem;
        padding: 10px 15px;
        background-color: #f8f9fa;
        border-radius: var(--border-radius);
        margin-bottom: 25px;
    }
    
    .dashboard-section {
        margin-bottom: 40px;
        padding: 25px;
        background-color: #f8fafc;
        border-radius: var(--border-radius);
        border: 1px solid var(--gray-light);
        transition: var(--transition);
    }
    
    .dashboard-section:hover {
        border-color: var(--accent-color);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }
    
    .dashboard-section h2 {
        color: var(--primary-color);
        font-size: 1.5rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--gray-light);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .dashboard-section h2::before {
        content: '📌';
        font-size: 1.2rem;
    }
    
    .tasks-list {
        list-style: none;
        padding: 0;
    }
    
    .task-item {
        background: white;
        padding: 18px 20px;
        margin-bottom: 12px;
        border-radius: var(--border-radius);
        border-left: 4px solid var(--secondary-color);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: var(--transition);
    }
    
    .task-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .task-description {
        flex: 1;
        font-weight: 500;
        color: var(--dark-color);
        font-size: 1rem;
    }
    
    .task-meta {
        display: flex;
        gap: 25px;
        align-items: center;
    }
    
    .task-project, .task-status {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 120px;
    }
    
    .task-label {
        font-size: 0.85rem;
        color: var(--gray-medium);
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .task-value {
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        min-width: 120px;
        text-align: center;
    }
    
    .status-pendiente { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    .status-enprogreso { background-color: #cce5ff; color: #004085; border: 1px solid #b8daff; }
    .status-completado { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    
    .no-tasks-message {
        text-align: center;
        padding: 40px 20px;
        color: var(--gray-medium);
        font-style: italic;
        background-color: #f8f9fa;
        border-radius: var(--border-radius);
        border: 2px dashed var(--gray-light);
    }
    
    .no-tasks-message::before {
        content: '📋';
        font-size: 2rem;
        display: block;
        margin-bottom: 10px;
    }
    
    .leader-request-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px dashed var(--gray-medium);
        padding: 25px;
        border-radius: var(--border-radius);
    }
    
    .leader-form {
        max-width: 500px;
        margin-top: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-group label::before {
        content: '🔒';
        font-size: 0.9rem;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--gray-light);
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: var(--transition);
        background-color: white;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.1);
    }
    
    .btn {
        padding: 12px 28px;
        border: none;
        border-radius: var(--border-radius);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(45, 107, 203, 0.3);
    }
    
    .btn-primary:active {
        transform: translateY(0);
    }
    
    .info-message {
        background-color: #e3f2fd;
        color: #1565c0;
        padding: 15px 20px;
        border-radius: var(--border-radius);
        border-left: 4px solid #2196f3;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 20px 0;
    }
    
    .info-message::before {
        content: '⏳';
        font-size: 1.2rem;
    }
    
    .leader-status-message {
        background-color: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: var(--border-radius);
        border-left: 4px solid #28a745;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 20px 0;
    }
    
    .leader-status-message a {
        color: #155724;
        font-weight: 600;
        text-decoration: none;
        margin-left: 5px;
        padding: 4px 10px;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: var(--border-radius);
        transition: var(--transition);
    }
    
    .leader-status-message a:hover {
        background-color: white;
        text-decoration: underline;
    }
    
    .leader-status-message::before {
        content: '👑';
        font-size: 1.2rem;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px;
            margin-top: 15px;
        }
        
        .task-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .task-meta {
            width: 100%;
            justify-content: space-between;
            gap: 15px;
        }
        
        .task-project, .task-status {
            min-width: auto;
            align-items: flex-start;
        }
        
        .dashboard-header h1 {
            font-size: 1.8rem;
        }
        
        .dashboard-section {
            padding: 20px;
        }
    }
    
    @media (max-width: 480px) {
        .dashboard-container {
            padding: 15px;
        }
        
        .task-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .status-badge {
            min-width: 100px;
        }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Panel de Inicio</h1>
        <div class="welcome-message">
            Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></strong>
        </div>
        <p class="instruction-text">En el menú superior puede gestionar sus proyectos y tareas.</p>
    </div>

    <?php if (!empty($tasks)): ?>
        <div class="dashboard-section">
            <h2>Mis Tareas Asignadas</h2>
            <ul class="tasks-list">
            <?php foreach ($tasks as $t): 
                $estadoClass = strtolower(str_replace(' ', '', $t['estado']));
                if ($estadoClass == 'enprogreso') $estadoClass = 'enprogreso';
                if ($estadoClass == 'pendiente') $estadoClass = 'pendiente';
                if ($estadoClass == 'completado') $estadoClass = 'completado';
            ?>
                <li class="task-item">
                    <div class="task-description">
                        <?php echo htmlspecialchars($t['descripcion']); ?>
                    </div>
                    <div class="task-meta">
                        <div class="task-project">
                            <span class="task-label">Proyecto</span>
                            <span class="task-value"><?php echo htmlspecialchars($t['proyecto_nombre'] ?? 'Sin proyecto'); ?></span>
                        </div>
                        <div class="task-status">
                            <span class="task-label">Estado</span>
                            <span class="status-badge status-<?php echo $estadoClass; ?>">
                                <?php echo htmlspecialchars($t['estado']); ?>
                            </span>
                        </div>
                        <?php if (!empty($t['fecha_limite'])): ?>
                        <div class="task-date">
                            <span class="task-label">Fecha Límite</span>
                            <span class="task-value"><?php echo htmlspecialchars($t['fecha_limite']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="dashboard-section">
            <h2>Mis Tareas</h2>
            <div class="no-tasks-message">
                No tienes tareas asignadas actualmente.
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <div class="leader-request-section">
            <h2>Gestión de Liderazgo</h2>
            <?php if (empty($_SESSION['is_lider'])): ?>
                <?php if (!empty($hasLeaderRequest)): ?>
                    <div class="info-message">
                        Ya enviaste una solicitud para ser líder. Espera aprobación del administrador.
                    </div>
                <?php else: ?>
                    <p>Solicita ser líder de equipo para gestionar proyectos y aprobar solicitudes.</p>
                    <form method="post" action="index.php?route=request_leader" class="leader-form">
                        <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                        <div class="form-group">
                            <label for="password">Confirma tu contraseña para solicitar ser líder</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Ingresa tu contraseña">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            📝 Solicitar ser líder
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="leader-status-message">
                    Eres líder del equipo. 
                    <a href="index.php?route=leader_requests">Ver solicitudes de líder pendientes</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>