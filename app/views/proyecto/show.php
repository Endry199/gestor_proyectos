<style>
    body {
        background: linear-gradient(120deg, #f0f4f8 0%, #e9ecef 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        color: var(--dark-color);
    }
    .project-detail-container {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.10);
        padding: 48px 36px 36px 36px;
        margin: 40px auto 0 auto;
        max-width: 1100px;
        animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1);
        border: 1.5px solid #e3eaf3;
    }
    .project-header {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        justify-content: space-between;
        gap: 32px;
        border-bottom: 2px solid var(--gray-light);
        padding-bottom: 28px;
        margin-bottom: 36px;
    }
    .project-title-section {
        flex: 2;
        min-width: 320px;
    }
    .project-title-section h1 {
        color: var(--primary-color);
        font-size: 2.5rem;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 18px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .project-title-section h1::before {
        content: '📁';
        font-size: 2.2rem;
    }
    .project-id {
        background: linear-gradient(90deg, #e3f0ff 0%, #f0f7ff 100%);
        color: var(--secondary-color);
        padding: 7px 18px;
        border-radius: 22px;
        font-weight: 700;
        font-family: 'Courier New', monospace;
        font-size: 1rem;
        border: 1.5px solid #d0e3ff;
        margin-left: 12px;
        box-shadow: 0 2px 8px rgba(45,107,203,0.07);
    }
    .project-meta {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        margin-top: 12px;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(33,37,41,0.04);
    }
    .project-description {
        background: linear-gradient(90deg, #f8fafc 60%, #e3f6ff 100%);
        padding: 32px 28px;
        border-radius: 14px;
        border-left: 5px solid var(--accent-color);
        margin-bottom: 38px;
        line-height: 1.8;
        font-size: 1.13rem;
        font-weight: 400;
        box-shadow: 0 2px 12px rgba(0,180,216,0.04);
    }
    .project-sections {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 32px;
        margin-bottom: 48px;
    }
    .section-card {
        background: #fff;
        border-radius: 16px;
        border: 1.5px solid #e3eaf3;
        padding: 32px 24px 28px 24px;
        transition: var(--transition);
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        animation: fadeInCard 0.7s cubic-bezier(.4,0,.2,1);
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .section-card h2 {
        color: var(--primary-color);
        font-size: 1.45rem;
        margin-bottom: 18px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e3eaf3;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }
    .leader-info, .member-item, .task-item {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(44,62,80,0.04);
        background: #f8fafd;
        border: 1px solid #e3eaf3;
        margin-bottom: 8px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .leader-info {
        background: linear-gradient(90deg, #f0f7ff 60%, #e3f0ff 100%);
        border-left: 4px solid var(--secondary-color);
        font-size: 1.08rem;
        font-weight: 500;
    }
    .leader-name {
        font-weight: 700;
        font-size: 1.13rem;
        color: var(--primary-color);
    }
    .member-item {
        justify-content: space-between;
        font-size: 1.05rem;
    }
    .member-name {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .member-actions {
        display: flex;
        gap: 10px;
    }
    .task-item {
        border-left: 4px solid var(--secondary-color);
        background: linear-gradient(90deg, #f8fafd 60%, #e3f0ff 100%);
        font-size: 1.05rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .task-description {
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--primary-color);
    }
    .task-meta {
        display: flex;
        gap: 18px;
        font-size: 0.97rem;
        color: var(--gray-medium);
        flex-wrap: wrap;
    }
    .task-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .completion-form {
        text-align: center;
        padding: 28px 0 18px 0;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 14px;
        border: 2px dashed var(--gray-medium);
        margin-bottom: 0;
    }
    .completion-message {
        text-align: center;
        padding: 22px 0;
        background-color: #d4edda;
        color: #155724;
        border-radius: 14px;
        border: 1px solid #c3e6cb;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0;
    }
    .btn, .btn-primary, .btn-danger, .btn-secondary {
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        padding: 10px 22px;
        box-shadow: 0 2px 8px rgba(44,62,80,0.07);
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: #fff;
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: #fff;
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 6px 16px rgba(45, 107, 203, 0.18);
    }
    .btn-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .btn-danger:hover {
        background: #f5c6cb;
        color: #721c24;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.13);
    }
    .btn-sm {
        padding: 6px 14px;
        font-size: 0.92rem;
    }
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        background: linear-gradient(90deg, #e3f0ff 0%, #f0f7ff 100%);
        color: var(--primary-color);
        border-radius: 14px;
        text-decoration: none;
        margin-top: 36px;
        transition: var(--transition);
        font-weight: 700;
        font-size: 1.08rem;
        box-shadow: 0 2px 8px rgba(33,37,41,0.07);
        border: 1.5px solid #d0e3ff;
    }
    .back-link:hover {
        background: var(--accent-color);
        color: #fff;
        box-shadow: 0 6px 16px rgba(0,180,216,0.13);
        border-color: var(--accent-color);
    }
    .no-content-message, .no-leader-message {
        background: #f8f9fa;
        border-radius: 14px;
        border: 2px dashed #e3eaf3;
        color: var(--gray-medium);
        font-style: italic;
        text-align: center;
        padding: 28px 0;
        font-size: 1.08rem;
        margin-bottom: 10px;
    }
    @media (max-width: 900px) {
        .project-detail-container {
            padding: 24px 6vw 24px 6vw;
        }
        .project-header {
            flex-direction: column;
            gap: 18px;
        }
        .project-title-section h1 {
            font-size: 2rem;
        }
        .project-sections {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 600px) {
        .project-detail-container {
            padding: 10px 2vw 10px 2vw;
        }
        .section-card {
            padding: 14px 6px 12px 6px;
        }
        .project-title-section h1 {
            font-size: 1.3rem;
        }
        .back-link {
            padding: 8px 10px;
            font-size: 0.95rem;
        }
    }
    .task-form {
        background: linear-gradient(90deg, #f8fafc 60%, #e3f6ff 100%);
        border-radius: 14px;
        border: 1.5px solid #e3eaf3;
        box-shadow: 0 2px 8px rgba(0,180,216,0.07);
        padding: 28px 22px 18px 22px;
        margin-top: 18px;
        margin-bottom: 0;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .task-form h3 {
        font-size: 1.18rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .task-form .form-group {
        margin-bottom: 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .task-form label {
        font-weight: 600;
        color: var(--secondary-color);
        font-size: 1rem;
        margin-bottom: 4px;
    }
    .task-form .form-control {
        border-radius: 10px;
        border: 1.5px solid #d0e3ff;
        font-size: 1.05rem;
        background: #f8fafd;
        padding: 12px 16px;
        transition: var(--transition);
        box-shadow: 0 1px 4px rgba(45,107,203,0.07);
    }
    .task-form .form-control:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(0,180,216,0.13);
    }
    .task-form textarea.form-control {
        min-height: 80px;
        resize: vertical;
    }
    .task-form button[type="submit"] {
        margin-top: 10px;
        width: 100%;
        font-size: 1.08rem;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px 0;
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--secondary-color) 100%);
        color: #fff;
        border: none;
        box-shadow: 0 2px 8px rgba(0,180,216,0.13);
        transition: var(--transition);
    }
    .task-form button[type="submit"]:hover {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);
        color: #fff;
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 6px 16px rgba(0,180,216,0.18);
    }
    .leader-form, .member-form {
        background: linear-gradient(90deg, #f8fafc 60%, #e3f6ff 100%);
        border-radius: 14px;
        border: 1.5px solid #e3eaf3;
        box-shadow: 0 2px 8px rgba(0,180,216,0.07);
        padding: 28px 22px 18px 22px;
        margin-top: 18px;
        margin-bottom: 0;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .leader-form .form-group, .member-form .form-group {
        margin-bottom: 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .leader-form label, .member-form label {
        font-weight: 600;
        color: var(--secondary-color);
        font-size: 1rem;
        margin-bottom: 4px;
    }
    .leader-form .form-control, .member-form .form-control {
        border-radius: 10px;
        border: 1.5px solid #d0e3ff;
        font-size: 1.05rem;
        background: #f8fafd;
        padding: 12px 16px;
        transition: var(--transition);
        box-shadow: 0 1px 4px rgba(45,107,203,0.07);
    }
    .leader-form .form-control:focus, .member-form .form-control:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(0,180,216,0.13);
    }
    .leader-form button[type="submit"], .member-form button[type="submit"] {
        margin-top: 10px;
        width: 100%;
        font-size: 1.08rem;
        font-weight: 700;
        border-radius: 10px;
        padding: 12px 0;
        background: linear-gradient(135deg, var(--accent-color) 0%, var(--secondary-color) 100%);
        color: #fff;
        border: none;
        box-shadow: 0 2px 8px rgba(0,180,216,0.13);
        transition: var(--transition);
    }
    .leader-form button[type="submit"]:hover, .member-form button[type="submit"]:hover {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);
        color: #fff;
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 6px 16px rgba(0,180,216,0.18);
    }
</style>

<div class="project-detail-container">
    <!-- Header del proyecto -->
    <div class="project-header">
        <div class="project-title-section">
            <h1>
                Proyecto: <?php echo htmlspecialchars($item['nombre']); ?>
                <span class="project-id">#<?php echo $item['id_proyecto']; ?></span>
            </h1>
            <div class="project-meta">
                <div class="meta-item">
                    📅 Creado: <?php echo htmlspecialchars($item['fecha_creacion']); ?>
                </div>
                <div class="meta-item">
                    📊 Estado: 
                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $item['estado'])); ?>">
                        <?php echo htmlspecialchars($item['estado']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Descripción del proyecto -->
    <div class="project-description">
        <?php echo nl2br(htmlspecialchars($item['descripcion'])); ?>
    </div>

    <!-- Secciones principales en grid -->
    <div class="project-sections">
        <!-- Sección Líder -->
        <div class="section-card leader-card">
            <h2>Líder del Proyecto</h2>
            <?php if ($lider): ?>
                <div class="leader-info">
                    <div></div>
                    <div class="leader-name">
                        👑 <?php echo htmlspecialchars($lider['nombre']); ?>
                        <?php if (!empty($_SESSION['is_admin']) && !empty($lider['user_id'])): ?>
                            <a href="index.php?route=admin_demote&uid=<?php echo $lider['user_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Degradar a este líder?');" style="margin-left:10px;">Degradar</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="no-leader-message">
                    No hay líder asignado
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['is_admin'])): ?>
            <div class="leader-form">
                <form method="post" action="index.php?route=proyecto_set_lider&id=<?php echo $item['id_proyecto']; ?>">
                    <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                    <div class="form-group">
                        <label>Asignar nuevo líder:</label>
                        <select name="id_lider" class="form-control" required>
                            <?php foreach ($todosLideres as $ld): ?>
                                <option value="<?php echo $ld['id_lider']; ?>" 
                                    <?php echo ($lider && $lider['id_lider']==$ld['id_lider'])?'selected':''; ?>>
                                    <?php echo htmlspecialchars($ld['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        👑 Asignar Líder
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sección Miembros -->
        <div class="section-card members-card">
            <h2>Miembros del Equipo</h2>
            <?php if (!empty($miembros)): ?>
                <ul class="members-list">
                <?php foreach ($miembros as $m): ?>
                    <li class="member-item">
                        <span class="member-name">
                            <?php echo htmlspecialchars($m['nombre']); ?>
                            <?php if (!empty($m['cargo'])): ?>
                                <span class="member-role">— <?php echo htmlspecialchars($m['cargo']); ?></span>
                            <?php endif; ?>
                        </span>
                        <div class="member-actions">
                            <?php if (!empty($_SESSION['user_id']) && ($this->model->isUserLiderOfProyecto($_SESSION['user_id'], $item['id_proyecto']) || !empty($_SESSION['is_admin']))): ?>
                                <a href="index.php?route=proyecto_remove_member&id=<?php echo $item['id_proyecto']; ?>&eid=<?php echo $m['id_empleado']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Quitar a <?php echo addslashes($m['nombre']); ?> del proyecto?');">
                                    🚫 Quitar
                                </a>
                                <a href="index.php?route=proyecto_delete_empleado&pid=<?php echo $item['id_proyecto']; ?>&eid=<?php echo $m['id_empleado']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('⚠️ ¿ELIMINAR permanentemente a <?php echo addslashes($m['nombre']); ?> del sistema?\n\nEsta acción eliminará todas sus asignaciones y borrará el registro permanentemente.');">
                                    🗑️ Eliminar
                                </a>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-content-message">
                    No hay miembros asignados
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['user_id']) && ($this->model->isUserLiderOfProyecto($_SESSION['user_id'], $item['id_proyecto']) || !empty($_SESSION['is_admin']))): ?>
            <div class="member-form">
                <form method="post" action="index.php?route=proyecto_add_member&id=<?php echo $item['id_proyecto']; ?>">
                    <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                    <div class="form-group">
                        <label>Agregar nuevo miembro:</label>
                        <select name="id_empleado" class="form-control" required>
                            <?php foreach ($todosEmpleados as $emp): ?>
                                <option value="<?php echo $emp['id_empleado']; ?>">
                                    <?php echo htmlspecialchars($emp['nombre']); ?><?php echo !empty($emp['cargo'])? ' — '.htmlspecialchars($emp['cargo']): ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        👥 Agregar Miembro
                    </button>
                </form>
            </div>
            
            <div class="create-employee-form">
                <form id="createEmpleadoForm" method="post" action="index.php?route=proyecto_create_empleado&id=<?php echo $item['id_proyecto']; ?>">
                    <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                    <div class="form-group">
                        <label>Crear nuevo empleado:</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>
                    </div>
                    <?php if (!empty($_SESSION['is_admin']) || (!empty($_SESSION['user_id']) && $this->model->isUserLiderOfProyecto($_SESSION['user_id'], $item['id_proyecto']))): ?>
                    <div class="form-group">
                        <label>Cargo (opcional):</label>
                        <input type="text" name="cargo" class="form-control" placeholder="Ej: Desarrollador, Analista" maxlength="50">
                    </div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-outline">➕ Crear Empleado</button>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sección Tareas -->
        <div class="section-card tasks-card">
            <h2>Tareas Pendientes</h2>
            <?php 
            $tareasPendientes = array_filter($tareas ?? [], function($t) { return $t['estado'] !== 'Completada'; });
            $tareasCompletadas = array_filter($tareas ?? [], function($t) { return $t['estado'] === 'Completada'; });
            ?>
            <?php if (!empty($tareasPendientes)): ?>
                <ul class="tasks-list">
                <?php foreach ($tareasPendientes as $t): ?>
                    <li class="task-item">
                        <div class="task-description">
                            <?php echo htmlspecialchars($t['descripcion']); ?>
                        </div>
                        <div class="task-meta">
                            <span>👤 <?php echo htmlspecialchars($t['empleado_nombre'] ?? 'Sin asignar'); ?></span>
                            <span>📊 <?php echo htmlspecialchars($t['estado']); ?></span>
                            <?php if (!empty($t['fecha_limite'])): ?>
                                <span>📅 <?php echo htmlspecialchars($t['fecha_limite']); ?></span>
                            <?php endif; ?>
                            <?php $canMark = false;
                                  $empleadoId = $_SESSION['empleado_id'] ?? null;
                                  $userId = $_SESSION['user_id'] ?? null;
                                  if ($empleadoId && $t['id_empleado'] == $empleadoId) $canMark = true;
                                  if ($userId && $this->model->isUserLiderOfProyecto($userId, $item['id_proyecto'])) $canMark = true;
                                  if (!empty($_SESSION['is_admin'])) $canMark = true;
                            ?>
                            <?php if ($canMark): ?>
                                <span>
                                    <a href="index.php?route=proyecto_mark_task&tid=<?php echo $t['id_tarea']; ?>&id=<?php echo $item['id_proyecto']; ?>" 
                                       class="btn btn-sm btn-primary" 
                                       onclick="return confirm('Marcar tarea como completada?');">Marcar completada</a>
                                </span>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-content-message">
                    No hay tareas pendientes
                </div>
            <?php endif; ?>

            <?php if (!empty($canCreateTask) || !empty($_SESSION['is_admin'])): ?>
                <div class="task-form">
                    <h3>Crear nueva tarea</h3>
                    <form method="post" action="index.php?route=proyecto_create_task&id=<?php echo $item['id_proyecto']; ?>">
                        <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                        <div class="form-group">
                            <label>Descripción de la tarea:</label>
                            <textarea name="descripcion" class="form-control" rows="3" required 
                                      placeholder="Describa la tarea a realizar..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Asignar a:</label>
                            <select name="id_empleado" class="form-control" required>
                                <?php foreach ($miembros as $emp): ?>
                                        <option value="<?php echo $emp['id_empleado']; ?>">
                                            <?php echo htmlspecialchars($emp['nombre']); ?><?php echo !empty($emp['cargo'])? ' — '.htmlspecialchars($emp['cargo']): ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Fecha límite (opcional):</label>
                            <input type="date" name="fecha_limite" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            ➕ Crear Tarea
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sección Tareas Completadas -->
        <div class="section-card tasks-card">
            <h2>Tareas Completadas</h2>
            <?php if (!empty($tareasCompletadas)): ?>
                <ul class="tasks-list">
                <?php foreach ($tareasCompletadas as $t): ?>
                    <li class="task-item" style="opacity:0.7;">
                        <div class="task-description">
                            <?php echo htmlspecialchars($t['descripcion']); ?>
                        </div>
                        <div class="task-meta">
                            <span>👤 <?php echo htmlspecialchars($t['empleado_nombre'] ?? 'Sin asignar'); ?></span>
                            <span>📊 <?php echo htmlspecialchars($t['estado']); ?></span>
                            <?php if (!empty($t['fecha_limite'])): ?>
                                <span>📅 <?php echo htmlspecialchars($t['fecha_limite']); ?></span>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-content-message">
                    No hay tareas completadas
                </div>
            <?php endif; ?>
        </div>

        <!-- Sección Acciones -->
        <div class="section-card actions-card">
            <h2>Acciones del Proyecto</h2>
            <?php if ($item['estado'] !== 'Completada' && ($canCreateTask || !empty($_SESSION['is_admin']))): ?>
                <div class="completion-form">
                    <form method="post" action="index.php?route=proyecto_complete&id=<?php echo $item['id_proyecto']; ?>" 
                          onsubmit="return confirm('¿Marcar proyecto como COMPLETADO?\n\nEsta acción cambiará el estado a \'Completada\' y no se podrá deshacer.');">
                        <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
                        <button type="submit" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">
                            ✅ Marcar como Completado
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="completion-message">
                    ✅ Proyecto completado
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formularios de creación -->
    <!-- Apartado de crear nuevo líder y crear empleado eliminado -->
    <!-- Enlace para volver -->
    <a href="index.php?route=proyectos" class="back-link">
        ↩️ Volver a la lista de proyectos
    </a>
</div>