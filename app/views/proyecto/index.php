<style>
    /* CSS PROFESIONAL PARA LISTADO DE PROYECTOS EMPRESARIAL */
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
    
    .projects-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
        margin-top: 20px;
        animation: fadeIn 0.5s ease;
        overflow: hidden;
    }
    
    .projects-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-light);
    }
    
    .projects-header h1 {
        color: var(--primary-color);
        font-size: 2.2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .projects-header h1::before {
        content: '📁';
        font-size: 2rem;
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
        text-decoration: none;
        text-align: center;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(45, 107, 203, 0.3);
        color: white;
    }
    
    .btn-primary:active {
        transform: translateY(0);
    }
    
    .projects-table-container {
        overflow-x: auto;
        border-radius: var(--border-radius);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--gray-light);
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    thead {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }
    
    th {
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        padding: 18px 20px;
        text-align: left;
        border: none;
    }
    
    th:first-child {
        border-top-left-radius: var(--border-radius);
    }
    
    th:last-child {
        border-top-right-radius: var(--border-radius);
    }
    
    tbody tr {
        border-bottom: 1px solid var(--gray-light);
        transition: var(--transition);
    }
    
    tbody tr:hover {
        background-color: #f8fafc;
    }
    
    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    
    tbody tr:nth-child(even):hover {
        background-color: #f0f7ff;
    }
    
    td {
        padding: 16px 20px;
        color: var(--dark-color);
        font-size: 0.95rem;
    }
    
    .id-cell {
        font-weight: 600;
        color: var(--primary-color);
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
    }
    
    .name-cell {
        font-weight: 500;
        color: var(--dark-color);
        max-width: 250px;
    }
    
    .status-cell {
        font-weight: 600;
    }
    
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        min-width: 100px;
        text-align: center;
    }
    
    .status-planificacion { background-color: #e3f2fd; color: #1565c0; border: 1px solid #bbdefb; }
    .status-enprogreso { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    .status-pausado { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .status-completada { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    
    .actions-cell {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .action-link {
        padding: 6px 14px;
        border-radius: var(--border-radius);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid transparent;
    }
    
    .action-view {
        background-color: #e3f2fd;
        color: #1565c0;
        border-color: #bbdefb;
    }
    
    .action-view:hover {
        background-color: #bbdefb;
        transform: translateY(-2px);
    }
    
    .action-view::before {
        content: '👁️';
    }
    
    .action-edit {
        background-color: #fff3cd;
        color: #856404;
        border-color: #ffeaa7;
    }
    
    .action-edit:hover {
        background-color: #ffeaa7;
        transform: translateY(-2px);
    }
    
    .action-edit::before {
        content: '✏️';
    }
    
    .action-complete {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }
    
    .action-complete:hover {
        background-color: #c3e6cb;
        transform: translateY(-2px);
    }
    
    .action-complete::before {
        content: '✅';
    }
    
    .action-disabled {
        background-color: #e9ecef;
        color: #6c757d;
        border-color: #dee2e6;
        cursor: not-allowed;
        opacity: 0.7;
    }
    
    .action-disabled::before {
        content: '✅';
    }
    
    .action-delete {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }
    
    .action-delete:hover {
        background-color: #f5c6cb;
        transform: translateY(-2px);
    }
    
    .action-delete::before {
        content: '🗑️';
    }
    
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: var(--gray-medium);
    }
    
    .empty-state::before {
        content: '📊';
        font-size: 3rem;
        display: block;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    .empty-state p {
        font-size: 1.1rem;
        margin-bottom: 20px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .projects-container {
            padding: 20px;
        }
        
        .projects-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .projects-header h1 {
            font-size: 1.8rem;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
        }
        
        .actions-cell {
            flex-direction: column;
            gap: 8px;
        }
        
        .action-link {
            width: 100%;
            justify-content: center;
            padding: 10px;
        }
        
        th, td {
            padding: 12px 15px;
        }
    }
    
    @media (max-width: 480px) {
        .projects-container {
            padding: 15px;
        }
        
        .projects-header h1 {
            font-size: 1.6rem;
        }
        
        .status-badge {
            min-width: 80px;
            font-size: 0.8rem;
            padding: 5px 10px;
        }
        
        th {
            font-size: 0.8rem;
            padding: 10px 12px;
        }
        
        td {
            font-size: 0.9rem;
            padding: 10px 12px;
        }
    }
</style>

<div class="projects-container">
    <div class="projects-header">
        <h1>Proyectos</h1>
        <?php if (!empty($_SESSION['is_admin'])): ?>
        <a class="btn btn-primary" href="index.php?route=proyecto_create">
            ➕ Crear nuevo proyecto
        </a>
        <?php endif; ?>
    </div>
    
    <?php if (!empty($items)): ?>
        <div class="projects-table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Proyecto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $it): 
                    $estadoClass = strtolower(str_replace(' ', '', $it['estado']));
                    if ($estadoClass == 'enprogreso') $estadoClass = 'enprogreso';
                    if ($estadoClass == 'planificacion') $estadoClass = 'planificacion';
                    if ($estadoClass == 'pausado') $estadoClass = 'pausado';
                    if ($estadoClass == 'completada') $estadoClass = 'completada';
                ?>
                    <tr>
                        <td class="id-cell">#<?php echo $it['id_proyecto']; ?></td>
                        <td class="name-cell"><?php echo htmlspecialchars($it['nombre']); ?></td>
                        <td class="status-cell">
                            <span class="status-badge status-<?php echo $estadoClass; ?>">
                                <?php echo htmlspecialchars($it['estado']); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="index.php?route=proyecto_show&id=<?php echo $it['id_proyecto']; ?>" class="action-link action-view" title="Ver detalles">
                                Ver
                            </a>
                            <?php if (empty($_SESSION['is_empleado'])): ?>
                            <a href="index.php?route=proyecto_edit&id=<?php echo $it['id_proyecto']; ?>" class="action-link action-edit" title="Editar proyecto">
                                Editar
                            </a>
                            <?php endif; ?>
                            <?php if ($it['estado'] !== 'Completada' && empty($_SESSION['is_empleado'])): ?>
                                <a href="index.php?route=proyecto_complete&id=<?php echo $it['id_proyecto']; ?>" 
                                   onclick="return confirm('¿Marcar proyecto como completado? Esta acción no se puede deshacer.');" 
                                   class="action-link action-complete" title="Marcar como completado">
                                    Completar
                                </a>
                            <?php elseif ($it['estado'] === 'Completada'): ?>
                                <span class="action-link action-disabled" title="Proyecto completado">
                                    Completado
                                </span>
                            <?php endif; ?>
                            <?php if (empty($_SESSION['is_empleado'])): ?>
                            <a href="#" 
                               data-delete="index.php?route=proyecto_delete&id=<?php echo $it['id_proyecto']; ?>" 
                               class="action-link action-delete link-delete" 
                               title="Eliminar proyecto"
                               onclick="return confirmDelete(this);">
                                Eliminar
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No hay proyectos registrados en el sistema.</p>
            <a class="btn btn-primary" href="index.php?route=proyecto_create">
                ➕ Crear primer proyecto
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(link) {
    const url = link.getAttribute('data-delete');
    if (confirm('¿Estás seguro de que deseas eliminar este proyecto? Esta acción no se puede deshacer.')) {
        window.location.href = url;
    }
    return false;
}
</script>