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

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
        color: var(--dark-color);
    }

    /* Contenedor Auth (Login/Register) centrado */
    .auth-wrapper {
        max-width: 450px;
        margin: 40px auto;
    }

    .dashboard-container {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
        animation: fadeIn 0.5s ease;
    }

    .dashboard-header {
        border-bottom: 2px solid var(--gray-light);
        padding-bottom: 20px;
        margin-bottom: 30px;
        text-align: center; /* Centrado para login */
    }

    .dashboard-header h1 {
        color: var(--primary-color);
        margin: 0;
    }

    /* Formularios */
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark-color);
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--gray-light);
        border-radius: var(--border-radius);
        box-sizing: border-box; /* Importante para que no se salga */
        font-size: 1rem;
        transition: var(--transition);
    }
    .form-control:focus {
        outline: none;
        border-color: var(--accent-color);
    }

    /* Botones */
    .btn {
        padding: 12px 28px;
        border: none;
        border-radius: var(--border-radius);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        color: white;
        width: 100%; /* Botón ancho completo para login */
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(45, 107, 203, 0.3); }

    /* Links secundarios en Login */
    .auth-links {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    .btn-outline {
        background: transparent;
        border: 2px solid var(--secondary-color);
        color: var(--secondary-color);
        width: 100%;
        box-sizing: border-box;
    }
    .btn-outline:hover { background: var(--secondary-color); color: white; }

    /* Tablas (Leader Requests) */
    .table-responsive { overflow-x: auto; }
    .styled-table {
        width: 100%;
        border-collapse: collapse;
        margin: 25px 0;
        font-size: 0.95rem;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        border-radius: var(--border-radius);
        overflow: hidden;
    }
    .styled-table thead tr {
        background-color: var(--primary-color);
        color: #ffffff;
        text-align: left;
    }
    .styled-table th, .styled-table td { padding: 15px 20px; }
    .styled-table tbody tr { border-bottom: 1px solid var(--gray-light); }
    .styled-table tbody tr:hover { background-color: #f0f7ff; }
    .action-link {
        color: var(--secondary-color);
        font-weight: bold;
        text-decoration: none;
    }
    .action-link:hover { text-decoration: underline; color: var(--primary-color); }
    .empty-state { text-align: center; color: var(--gray-medium); padding: 40px; font-style: italic; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
<div class="dashboard-container">
    <div class="dashboard-header" style="text-align: left; display: flex; justify-content: space-between; align-items: center;">
        <h1>Solicitudes de Líder</h1>
        <a href="index.php?route=dashboard" class="btn btn-outline" style="width: auto; padding: 8px 16px; font-size: 0.9rem;">
            ← Volver al Panel de Inicio
        </a>
    </div>

    <div class="dashboard-section">
        <?php if (!empty($requests)): ?>
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha de Solicitud</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($requests as $r): ?>
                        <tr>
                            <td>#<?php echo $r['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($r['name']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($r['email']); ?></td>
                            <td>
                                <span style="color: var(--gray-medium); font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($r['created_at']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?route=approve_leader_request&id=<?php echo $r['id']; ?>" class="btn btn-primary" style="width: auto; padding: 6px 12px; font-size: 0.85rem;">
                                    ✅ Aprobar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div style="font-size: 3rem; margin-bottom: 10px;">📭</div>
                No hay solicitudes pendientes en este momento.
            </div>
        <?php endif; ?>
    </div>
</div>