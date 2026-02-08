<style>
    /* CSS PROFESIONAL PARA FORMULARIO DE EDICIÓN DE PROYECTOS */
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
    
    .edit-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 40px;
        margin-top: 20px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        animation: slideIn 0.5s ease;
        border-top: 4px solid var(--secondary-color);
    }
    
    .edit-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .edit-header h1 {
        color: var(--primary-color);
        font-size: 2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .edit-header h1::before {
        content: '✏️';
        font-size: 1.8rem;
    }
    
    .project-id {
        background-color: #f0f7ff;
        color: var(--secondary-color);
        padding: 8px 16px;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        border: 1px solid #d0e3ff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .project-id::before {
        content: '#';
        opacity: 0.7;
    }
    
    .last-updated {
        color: var(--gray-medium);
        font-size: 0.9rem;
        font-style: italic;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .last-updated::before {
        content: '🕒';
        font-size: 0.8rem;
    }
    
    #proyEdit {
        display: grid;
        gap: 25px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-group label {
        font-weight: 600;
        color: var(--dark-color);
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-group label::before {
        font-size: 0.9rem;
    }
    
    .form-group:nth-child(1) label::before { content: '📋'; }
    .form-group:nth-child(2) label::before { content: '📝'; }
    .form-group:nth-child(3) label::before { content: '📊'; }
    .form-group:nth-child(4) label::before { content: '👑'; }
    
    .form-control {
        padding: 14px 18px;
        border: 2px solid var(--gray-light);
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: var(--transition);
        background-color: white;
        font-family: inherit;
        width: 100%;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(0, 180, 216, 0.1);
    }
    
    .form-control.editing {
        border-color: var(--accent-color);
        background-color: #f8fdff;
    }
    
    textarea.form-control {
        min-height: 150px;
        resize: vertical;
        line-height: 1.5;
    }
    
    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231a365d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 18px center;
        background-size: 16px;
        padding-right: 45px;
    }
    
    .status-controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 5px;
    }
    
    .status-option {
        padding: 10px 20px;
        background-color: #f8f9fa;
        border-radius: var(--border-radius);
        border: 2px solid var(--gray-light);
        font-size: 0.95rem;
        color: var(--dark-color);
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-width: 150px;
        justify-content: center;
    }
    
    .status-option:hover {
        background-color: #e9ecef;
        transform: translateY(-2px);
    }
    
    .status-option.selected {
        background-color: #e3f2fd;
        border-color: var(--secondary-color);
        color: var(--primary-color);
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(45, 107, 203, 0.1);
    }
    
    .status-option.pendiente.selected { background-color: #fff3cd; border-color: #ffc107; color: #856404; }
    .status-option.enprogreso.selected { background-color: #d1ecf1; border-color: #00b4d8; color: #0c5460; }
    .status-option.completada.selected { background-color: #d4edda; border-color: #28a745; color: #155724; }
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid var(--gray-light);
        flex-wrap: wrap;
    }
    
    .btn {
        padding: 14px 32px;
        border: none;
        border-radius: var(--border-radius);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        min-width: 150px;
        flex: 1;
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
    
    .btn-secondary {
        background-color: white;
        color: var(--dark-color);
        border: 2px solid var(--gray-light);
    }
    
    .btn-secondary:hover {
        background-color: var(--gray-light);
        border-color: var(--gray-medium);
    }
    
    .btn-danger {
        background-color: white;
        color: var(--danger-color);
        border: 2px solid var(--danger-color);
    }
    
    .btn-danger:hover {
        background-color: var(--danger-color);
        color: white;
    }
    
    .no-leaders-message {
        background-color: #fff3cd;
        color: #856404;
        padding: 20px;
        border-radius: var(--border-radius);
        border-left: 4px solid #ffc107;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-top: 10px;
    }
    
    .no-leaders-message::before {
        content: '⚠️';
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .no-leaders-message p {
        margin: 0;
        line-height: 1.6;
    }
    
    .form-helper {
        font-size: 0.85rem;
        color: var(--gray-medium);
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .form-helper::before {
        content: '💡';
    }
    
    .changes-indicator {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
        padding: 12px 20px;
        border-radius: var(--border-radius);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: none;
        align-items: center;
        gap: 10px;
        z-index: 1000;
        animation: pulse 2s infinite;
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 4px 12px rgba(45, 107, 203, 0.15); }
        50% { box-shadow: 0 4px 20px rgba(45, 107, 203, 0.3); }
        100% { box-shadow: 0 4px 12px rgba(45, 107, 203, 0.15); }
    }
    
    @media (max-width: 768px) {
        .edit-container {
            padding: 25px;
            margin: 15px;
        }
        
        .edit-header h1 {
            font-size: 1.6rem;
        }
        
        .edit-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        #proyEdit {
            gap: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            padding: 16px;
            min-width: auto;
        }
        
        .form-control {
            padding: 12px 16px;
        }
        
        .status-option {
            min-width: 120px;
        }
        
        .changes-indicator {
            bottom: 10px;
            right: 10px;
            left: 10px;
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        .edit-container {
            padding: 20px;
            margin: 10px;
        }
        
        .edit-header h1 {
            font-size: 1.4rem;
        }
        
        .project-id {
            padding: 6px 12px;
            font-size: 1rem;
        }
        
        .status-option {
            min-width: 100%;
            padding: 12px;
        }
    }
</style>

<?php if (empty($_SESSION['is_empleado'])): ?>
<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1>Editar Proyecto <span class="project-id"><?php echo $item['id_proyecto']; ?></span></h1>
            <div class="last-updated">Editando proyecto: <?php echo htmlspecialchars($item['nombre']); ?></div>
        </div>
    </div>
    
    <form action="index.php?route=proyecto_edit&id=<?php echo $item['id_proyecto']; ?>" method="post" id="proyEdit">
        <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
        <div class="form-group">
            <label for="nombre">Nombre del Proyecto</label>
            <input type="text" name="nombre" id="nombre" class="form-control editing" 
                   value="<?php echo htmlspecialchars($item['nombre']); ?>" required 
                   placeholder="Nombre del proyecto" maxlength="100">
            <span class="form-helper">Modifique el nombre del proyecto según sea necesario</span>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción Detallada</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="5"
                      placeholder="Describa los objetivos, alcance y detalles del proyecto..."><?php echo htmlspecialchars($item['descripcion']); ?></textarea>
            <span class="form-helper">Actualice la descripción del proyecto</span>
        </div>
        
        <div class="form-group">
            <label for="estado">Estado del Proyecto</label>
            <input type="hidden" name="estado" id="estadoInput" value="<?php echo htmlspecialchars($item['estado']); ?>">
            <div class="status-controls">
                <div class="status-option pendiente <?php echo ($item['estado'] == 'Pendiente') ? 'selected' : ''; ?>" 
                     data-value="Pendiente">
                    📋 Pendiente
                </div>
                <div class="status-option enprogreso <?php echo ($item['estado'] == 'En Progreso') ? 'selected' : ''; ?>" 
                     data-value="En Progreso">
                    🚀 En Progreso
                </div>
                <div class="status-option completada <?php echo ($item['estado'] == 'Completada') ? 'selected' : ''; ?>" 
                     data-value="Completada">
                    ✅ Completada
                </div>
            </div>
            <span class="form-helper">Seleccione el estado actual del proyecto</span>
        </div>
        
        <div class="form-group">
            <label for="id_lider">Líder Responsable</label>
            <?php if (!empty($todosLideres)): ?>
                <select name="id_lider" id="id_lider" class="form-control" required>
                    <?php foreach ($todosLideres as $ld): ?>
                        <option value="<?php echo $ld['id_lider']; ?>" 
                                <?php echo ($item['id_lider'] == $ld['id_lider']) ? 'selected' : ''; ?>
                                data-selected="<?php echo ($item['id_lider'] == $ld['id_lider']) ? 'true' : 'false'; ?>">
                            👑 <?php echo htmlspecialchars($ld['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-helper">Asigne o cambie el líder responsable del proyecto</span>
            <?php else: ?>
                <div class="no-leaders-message">
                    <p><em>No hay líderes registrados en la base de datos. Contacte al administrador.</em></p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                💾 Guardar Cambios
            </button>
            <a href="index.php?route=proyecto_show&id=<?php echo $item['id_proyecto']; ?>" class="btn btn-secondary">
                👁️ Ver Proyecto
            </a>
            <a href="index.php?route=proyectos" class="btn btn-secondary">
                ↩️ Volver a Proyectos
            </a>
            <?php if ($item['estado'] !== 'Completada'): ?>
                <a href="index.php?route=proyecto_complete&id=<?php echo $item['id_proyecto']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('¿Marcar proyecto #<?php echo $item['id_proyecto']; ?> como completado? Esta acción no se puede deshacer.');">
                    ✅ Completar Ahora
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>
<?php else: ?>
<div class="edit-container">
    <div class="edit-header">
        <h1>No autorizado</h1>
    </div>
    <p>Los empleados no pueden editar proyectos. <a href="index.php?route=proyecto_show&id=<?php echo $item['id_proyecto']; ?>">Ver proyecto</a></p>
</div>
<?php endif; ?>

<div class="changes-indicator" id="changesIndicator">
    <span>⚠️ Tienes cambios sin guardar</span>
    <button onclick="document.getElementById('proyEdit').submit()">Guardar ahora</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('proyEdit');
    const estadoInput = document.getElementById('estadoInput');
    const statusOptions = document.querySelectorAll('.status-option');
    const changesIndicator = document.getElementById('changesIndicator');
    let hasUnsavedChanges = false;
    
    // Configurar controles de estado
    statusOptions.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            
            // Remover selección de todas las opciones
            statusOptions.forEach(opt => opt.classList.remove('selected'));
            
            // Agregar selección a la opción clickeada
            this.classList.add('selected');
            
            // Actualizar input hidden
            estadoInput.value = value;
            
            // Marcar como cambios
            markAsChanged();
        });
    });
    
    // Detectar cambios en el formulario
    const formInputs = form.querySelectorAll('input, textarea, select');
    formInputs.forEach(input => {
        const initialValue = input.value;
        const isSelect = input.tagName === 'SELECT';
        
        input.addEventListener('change', function() {
            const currentValue = isSelect ? 
                this.options[this.selectedIndex].value : 
                this.value;
            
            if (currentValue !== initialValue) {
                markAsChanged();
            } else if (checkIfNoChanges()) {
                clearChanges();
            }
        });
        
        input.addEventListener('input', function() {
            const currentValue = this.value;
            if (currentValue !== initialValue) {
                markAsChanged();
            } else if (checkIfNoChanges()) {
                clearChanges();
            }
        });
    });
    
    // Marcar como con cambios
    function markAsChanged() {
        if (!hasUnsavedChanges) {
            hasUnsavedChanges = true;
            changesIndicator.style.display = 'flex';
            
            // Agregar clase a los campos modificados
            formInputs.forEach(input => {
                if (input.value !== input.defaultValue) {
                    input.classList.add('editing');
                }
            });
        }
    }
    
    // Verificar si hay cambios
    function checkIfNoChanges() {
        let hasChanges = false;
        formInputs.forEach(input => {
            if (input.value !== input.defaultValue) {
                hasChanges = true;
            }
        });
        return !hasChanges;
    }
    
    // Limpiar indicador de cambios
    function clearChanges() {
        hasUnsavedChanges = false;
        changesIndicator.style.display = 'none';
        formInputs.forEach(input => {
            input.classList.remove('editing');
        });
    }
    
    // Confirmar antes de salir si hay cambios sin guardar
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = 'Tienes cambios sin guardar. ¿Estás seguro de que quieres salir?';
        }
    });
    
    // Manejar envío del formulario
    form.addEventListener('submit', function(e) {
        // Validar nombre
        const nombre = document.getElementById('nombre').value.trim();
        if (!nombre) {
            e.preventDefault();
            alert('Por favor, ingrese un nombre para el proyecto.');
            document.getElementById('nombre').focus();
            return false;
        }
        
        // Mostrar mensaje de confirmación
        if (hasUnsavedChanges) {
            if (!confirm('¿Guardar los cambios realizados al proyecto?')) {
                e.preventDefault();
                return false;
            }
        }
        
        return true;
    });
    
    // Botón de completar ahora - confirmación mejorada
    const completeBtn = document.querySelector('.btn-danger');
    if (completeBtn) {
        completeBtn.addEventListener('click', function(e) {
            if (!confirm(`¿Marcar el proyecto "${document.getElementById('nombre').value}" como COMPLETADO?\n\nEsta acción actualizará el estado a "Completada" y no se podrá deshacer.`)) {
                e.preventDefault();
                return false;
            }
        });
    }
});
</script>