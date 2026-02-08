<?php
class DashboardController
{
    public function index()
    {
        $tasks = [];
        $hasLeaderRequest = false;
        if (!empty($_SESSION['user_id'])) {
            require_once __DIR__ . '/../models/ProyectoModel.php';
            require_once __DIR__ . '/../models/UserModel.php';
            $pm = new ProyectoModel();
            $um = new UserModel();
            $empleado = $pm->getEmpleadoByUserId($_SESSION['user_id']);
            if ($empleado) {
                $tasks = $pm->listTareasByEmpleado($empleado['id_empleado']);
            }
            $hasLeaderRequest = $um->hasLeaderRequest($_SESSION['user_id']);
        }
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/dashboard/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function requestLeader()
    {
        if (empty($_SESSION['user_id'])) { header('Location: index.php?route=login'); exit; }
        \GestorProyecto\Core\Csrf::verify();
        require_once __DIR__ . '/../models/UserModel.php';
        $um = new UserModel();
        $userId = $_SESSION['user_id'];

        // Verificar si ya existe una solicitud pendiente
        if ($um->hasLeaderRequest($userId)) {
            $_SESSION['pending'] = 'Ya solicitaste ser líder y está pendiente.';
            header('Location: index.php?route=dashboard'); exit;
        }

        $user = $um->findById($userId);
        if ($user) {
            $um->createLeaderRequest($userId, $user['name'], $user['email']);
            $_SESSION['success'] = 'Solicitud enviada. Espera aprobación de otro líder.';
        }
        header('Location: index.php?route=dashboard'); exit;
    }

    /**
     * Muestra la interfaz de solicitudes pendientes (Solo para Líderes)
     */
    public function showLeaderRequests()
    {
        // Seguridad: Solo los líderes pueden acceder
        if (empty($_SESSION['is_lider']) || $_SESSION['is_lider'] !== true) {
            $_SESSION['error'] = "No tienes permisos para acceder a esta sección.";
            header('Location: index.php?route=dashboard'); 
            exit;
        }

        require_once __DIR__ . '/../models/UserModel.php';
        $um = new UserModel();
        $requests = $um->listLeaderRequests();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/dashboard/leader_requests.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Procesa la aprobación de una solicitud (Solo para Líderes)
     */
    public function approveLeader()
    {
        if (empty($_SESSION['is_lider']) || $_SESSION['is_lider'] !== true) {
            header('Location: index.php'); 
            exit;
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            require_once __DIR__ . '/../models/UserModel.php';
            $um = new UserModel();
            
            if ($um->approveLeaderRequest($id)) {
                $_SESSION['approved'] = "El usuario ha sido promovido a Líder exitosamente.";
            } else {
                $_SESSION['error'] = "Ocurrió un error al procesar la solicitud.";
            }
        }

        header('Location: index.php?route=leader_requests');
        exit;
    }

    public function adminDemote()
    {
        if (empty($_SESSION['user_id'])) { header('Location: index.php?route=login'); exit; }
        require_once __DIR__ . '/../models/UserModel.php';
        $um = new UserModel();
        if (empty($_SESSION['is_admin'])) {
            echo 'No autorizado.'; exit;
        }
        $uid = (int)($_GET['uid'] ?? 0);
        if (!$uid) { header('Location: index.php?route=dashboard'); exit; }
        $um->removeLiderByUserId($uid);
        echo "Usuario degradado. <a href='index.php?route=dashboard'>Volver</a>";
        exit;
    }
}