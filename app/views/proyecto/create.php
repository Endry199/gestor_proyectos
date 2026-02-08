<style>
    /* CSS PROFESIONAL PARA FORMULARIO DE CREACIÓN DE PROYECTOS */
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
    
    .form-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 40px;
        margin-top: 20px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        animation: slideIn 0.5s ease;
    }
    
    .form-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-light);
    }
    
    .form-header h1 {
        color: var(--primary-color);
        font-size: 2.2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .form-header h1::before {
        content: '🚀';
        font-size: 2rem;
    }
    
    .form-description {
        color: var(--gray-medium);
        margin-top: 10px;
        font-size: 1rem;
        line-height: 1.6;
    }
    
    #proyCreate {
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
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 20px;
        padding-top: 25px;
        border-top: 1px solid var(--gray-light);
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
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
        flex: 1;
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
    
    .no-leaders-message em {
        font-style: italic;
        color: #664d03;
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
    
    .option-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 5px;
    }
    
    .option-item {
        padding: 8px 16px;
        background-color: #f8f9fa;
        border-radius: var(--border-radius);
        border: 1px solid var(--gray-light);
        font-size: 0.9rem;
        color: var(--dark-color);
    }
    
    .option-item.selected {
        background-color: #e3f2fd;
        border-color: var(--secondary-color);
        color: var(--primary-color);
        font-weight: 500;
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .form-container {
            padding: 25px;
            margin: 15px;
        }
        
        .form-header h1 {
            font-size: 1.8rem;
        }
        
        #proyCreate {
            gap: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            padding: 16px;
        }
        
        .form-control {
            padding: 12px 16px;
        }
    }
    
    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
            margin: 10px;
        }
        
        .form-header h1 {
            font-size: 1.6rem;
        }
        
        .form-description {
            font-size: 0.95rem;
        }
        
        .no-leaders-message {
            padding: 15px;
            font-size: 0.9rem;
        }
    }
</style>

<?php
require_once __DIR__ . '/../../models/UserModel.php';
$userId = $_SESSION['user_id'] ?? null;
$userModel = new UserModel();
$esAdmin = $userModel->isAdmin($userId);
?>

<?php if ($esAdmin): ?>
<div class="form-container">
    <div class="form-header">
        <h1>Crear Nuevo Proyecto</h1>
        <p class="form-description">Complete el formulario para crear un nuevo proyecto en el sistema.</p>
    </div>
    <form action="index.php?route=proyecto_create" method="post" id="proyCreate">
        <input type="hidden" name="_csrf" value="<?php echo \GestorProyecto\Core\Csrf::token(); ?>">
        <div class="form-group">
            <label for="nombre">Nombre del Proyecto</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required 
                   placeholder="Ej: Desarrollo de Sistema CRM" maxlength="100">
            <span class="form-helper">Ingrese un nombre descriptivo para el proyecto</span>
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción Detallada</label>
            <textarea name="descripcion" id="descripcion" class="form-control" 
                      placeholder="Describa los objetivos, alcance y detalles del proyecto..." 
                      rows="5"></textarea>
            <span class="form-helper">Opcional: Detalles adicionales sobre el proyecto</span>
        </div>
        <div class="form-group">
            <label for="estado">Estado del Proyecto</label>
            <div class="option-group">
                <div class="option-item selected" data-value="Pendiente">📋 Pendiente</div>
                <div class="option-item" data-value="En Progreso">🚀 En Progreso</div>
                <div class="option-item" data-value="Completada">✅ Completada</div>
            </div>
            <input type="hidden" name="estado" id="estado" value="Pendiente">
        </div>
        <div class="form-group">
            <label for="id_lider">Líder del Proyecto</label>
            <?php if (!empty($todosLideres)): ?>
                <select name="id_lider" id="id_lider" class="form-control" required>
                    <?php foreach ($todosLideres as $ld): ?>
                        <option value="<?php echo $ld['id_lider']; ?>">
                            👑 <?php echo htmlspecialchars($ld['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-helper">Seleccione el líder responsable del proyecto</span>
            <?php else: ?>
                <div class="no-leaders-message">
                    <p><em>No hay líderes disponibles en el sistema. Puedes crear uno después desde la vista del proyecto o contactar al administrador.</em></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                🚀 Crear Proyecto
            </button>
            <a href="index.php?route=proyectos" class="btn btn-secondary">
                ↩️ Cancelar
            </a>
        </div>
    </form>
</div>
<?php else: ?>
<div class="form-container">
    <div class="form-header">
        <h1>No autorizado</h1>
        <p class="form-description">Solo el gerente/admin puede crear proyectos. <a href="index.php?route=proyectos">Volver a proyectos</a></p>
    </div>
</div>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const estadoInput = document.getElementById('estado');
    const optionItems = document.querySelectorAll('.option-item');

    optionItems.forEach(item => {
        item.addEventListener('click', function() {
            optionItems.forEach(i => i.classList.remove('selected'));
            this.classList.add('selected');
            estadoInput.value = this.getAttribute('data-value');
        });
    });

    // Validación del formulario
    const form = document.getElementById('proyCreate');
    form.addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        if (!nombre) {
            e.preventDefault();
            alert('Por favor, ingrese un nombre para el proyecto.');
            document.getElementById('nombre').focus();
            return false;
        }
        return true;
    });
});
</script>