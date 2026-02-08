<?php
require_once __DIR__ . '/../models/ProyectoModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class ProyectoController
{
    protected $model;
    public function __construct(){
        $this->model = new ProyectoModel();
    }

    protected function authRequired()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?route=login'); exit;
        }
    }

    protected function ensureNotEmpleado()
    {
        if (!empty($_SESSION['is_empleado'])) {
            $_SESSION['error'] = 'Acción no permitida para empleados.';
            header('Location: index.php?route=dashboard'); exit;
        }
    }

    public function index()
    {
        $this->authRequired();
        $page = max(1, (int)($_GET['p'] ?? 1));
        $per = 10;
        $offset = ($page - 1) * $per;
        $items = $this->model->all($per, $offset);
        $total = $this->model->count();
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/proyecto/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function create()
    {
        $this->authRequired();
        // Solo el admin@admin.com puede crear proyectos
        $userId = $_SESSION['user_id'] ?? null;
        $userModel = new UserModel();
        if (!$userModel->isAdmin($userId)) {
            $_SESSION['error'] = 'Solo el administrador puede crear proyectos.';
            header('Location: index.php?route=proyectos'); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \GestorProyecto\Core\Csrf::verify();
            $data = $_POST;
            if (empty($data['nombre'])) {
                $_SESSION['error'] = 'Nombre es obligatorio.';
                header('Location: index.php?route=proyecto_create'); exit;
            }
            $this->model->create($data);
            $_SESSION['success'] = 'Proyecto creado.';
            header('Location: index.php?route=proyectos'); exit;
        }
        $todosLideres = $this->model->listAllLideres();
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/proyecto/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function edit()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->model->find($id);
        if (!$item) { $_SESSION['error'] = 'No encontrado.'; header('Location: index.php?route=proyectos'); exit; }
        $userId = $_SESSION['user_id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \GestorProyecto\Core\Csrf::verify();
            if (empty($_SESSION['is_admin']) && !$this->model->isUserLiderOfProyecto($userId, $id)) {
                $_SESSION['error'] = 'No autorizado.';
                header('Location: index.php?route=proyecto_show&id=' . $id); exit;
            }
            $this->model->update($id, $_POST);
            $_SESSION['success'] = 'Actualizado.';
            header('Location: index.php?route=proyectos'); exit;
        }
        $todosLideres = $this->model->listAllLideres();
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/proyecto/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function show()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->model->find($id);
        if (!$item) { $_SESSION['error'] = 'No encontrado.'; header('Location: index.php?route=proyectos'); exit; }
        $lider = $this->model->getLiderByProyecto($id);
        $miembros = $this->model->getEmpleados($id);
        $todosEmpleados = $this->model->listAllEmpleados();
        $todosLideres = $this->model->listAllLideres();
        $tareas = $this->model->listTareasByProyecto($id);
        $userId = $_SESSION['user_id'] ?? null;
        $canCreateTask = $userId ? $this->model->isUserLiderOfProyecto($userId, $id) : false;
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/proyecto/show.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function addMember()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId || (!$this->model->isUserLiderOfProyecto($userId, $id) && empty($_SESSION['is_admin']))) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . $id); exit;
        }
        \GestorProyecto\Core\Csrf::verify();
        $id_empleado = (int)($_POST['id_empleado'] ?? 0);
        if ($id && $id_empleado) {
            $this->model->assignEmpleado($id, $id_empleado);
            $_SESSION['success'] = 'Miembro asignado.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function removeMember()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId || (!$this->model->isUserLiderOfProyecto($userId, $id) && empty($_SESSION['is_admin']))) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . $id); exit;
        }
        $id_empleado = (int)($_GET['eid'] ?? 0);
        if ($id && $id_empleado) {
            $this->model->unassignEmpleado($id, $id_empleado);
            $_SESSION['success'] = 'Miembro removido.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function deleteEmpleado()
    {
        $this->authRequired();
        $this->ensureNotEmpleado();
        $projectId = (int)($_GET['pid'] ?? 0);
        $id_empleado = (int)($_GET['eid'] ?? 0);
        if (!$projectId || !$id_empleado) { header('Location: index.php?route=proyectos'); exit; }
        // sólo el líder del proyecto puede despedir
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId || !$this->model->isUserLiderOfProyecto($userId, $projectId)) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . $projectId); exit;
        }
        $ok = $this->model->deleteEmpleado($id_empleado);
        if ($ok) $_SESSION['success'] = 'Empleado eliminado del sistema.'; else $_SESSION['error'] = 'No se pudo eliminar el empleado.';
        header('Location: index.php?route=proyecto_show&id=' . $projectId); exit;
    }

    public function setLider()
    {
        $this->authRequired();
        \GestorProyecto\Core\Csrf::verify();
        if (empty($_SESSION['is_admin'])) {
            $_SESSION['error'] = 'Solo el administrador puede asignar líderes.';
            header('Location: index.php?route=proyecto_show&id=' . ($_GET['id'] ?? '')); exit;
        }
        $id = (int)($_GET['id'] ?? 0);
        $id_lider = (int)($_POST['id_lider'] ?? 0);
        if ($id && $id_lider) {
            $this->model->update($id, ['nombre'=>$this->model->find($id)['nombre'],'id_lider'=>$id_lider]);
            $_SESSION['success'] = 'Líder asignado.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function complete()
    {
        $this->authRequired();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { \GestorProyecto\Core\Csrf::verify(); }
        $id = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'] ?? null;
        if ($id) {
            if ($this->model->isUserLiderOfProyecto($userId, $id) || !empty($_SESSION['is_admin'])) {
                $this->model->setEstado($id, 'Completada');
                $_SESSION['success'] = 'Proyecto marcado como completado.';
            } else {
                $_SESSION['error'] = 'No autorizado.';
            }
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function createLider()
    {
        $this->authRequired();
        $this->ensureNotEmpleado();
        $id = (int)($_GET['id'] ?? 0);
        \GestorProyecto\Core\Csrf::verify();
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre) {
            $this->model->createLider($nombre);
            $_SESSION['success'] = 'Líder creado.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function createEmpleado()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        \GestorProyecto\Core\Csrf::verify();
        $nombre = trim($_POST['nombre'] ?? '');
        // Permisos: solo administrador o líder del proyecto pueden crear empleados aquí
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId || (empty($_SESSION['is_admin']) && !$this->model->isUserLiderOfProyecto($userId, $id))) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . $id); exit;
        }
        // El administrador o el líder del proyecto pueden asignar el campo 'cargo'. Si no, se ignora.
        $cargo = null;
        $canAssignCargo = false;
        if (!empty($_SESSION['is_admin'])) {
            $canAssignCargo = true;
        } elseif ($userId && $id && $this->model->isUserLiderOfProyecto($userId, $id)) {
            $canAssignCargo = true;
        }
        if ($canAssignCargo) {
            $cargo = trim($_POST['cargo'] ?? '') ?: null;
        }
        if ($nombre) {
            $this->model->createEmpleado($nombre, $cargo);
            $_SESSION['success'] = 'Empleado creado.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function createTask()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0); // proyecto id
        \GestorProyecto\Core\Csrf::verify();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$id || !$userId) { header('Location: index.php?route=proyectos'); exit; }
        // solo líder puede crear tareas
        if (!$this->model->isUserLiderOfProyecto($userId, $id) && empty($_SESSION['is_admin'])) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . $id); exit;
        }
        $descripcion = trim($_POST['descripcion'] ?? '');
        $id_empleado = (int)($_POST['id_empleado'] ?? 0);
        $fecha_limite = $_POST['fecha_limite'] ?? null;
        if ($descripcion && $id_empleado) {
            $this->model->createTarea($id, $id_empleado, $descripcion, $fecha_limite ?: null);
            $_SESSION['success'] = 'Tarea creada.';
        }
        header('Location: index.php?route=proyecto_show&id=' . $id); exit;
    }

    public function markTask()
    {
        $this->authRequired();
        $taskId = (int)($_GET['tid'] ?? 0);
        if (!$taskId) { header('Location: index.php?route=proyectos'); exit; }
        $task = $this->model->getTareaById($taskId);
        if (!$task) { $_SESSION['error'] = 'Tarea no encontrada.'; header('Location: index.php?route=proyectos'); exit; }

        $userId = $_SESSION['user_id'] ?? null;
        $empleadoId = $_SESSION['empleado_id'] ?? null;

        $allowed = false;
        if ($empleadoId && $task['id_empleado'] == $empleadoId) $allowed = true;
        if ($userId && $this->model->isUserLiderOfProyecto($userId, $task['id_proyecto'])) $allowed = true;
        if (!empty($_SESSION['is_admin'])) $allowed = true;

        if (!$allowed) {
            $_SESSION['error'] = 'No autorizado.';
            header('Location: index.php?route=proyecto_show&id=' . ($task['id_proyecto'] ?? 0)); exit;
        }

        $this->model->setTareaEstado($taskId, 'Completada');
        $_SESSION['success'] = 'Tarea marcada como completada.';
        header('Location: index.php?route=proyecto_show&id=' . ($task['id_proyecto'] ?? 0)); exit;
    }

    public function delete()
    {
        $this->authRequired();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $this->model->delete($id);
            $_SESSION['success'] = 'Eliminado.';
        }
        header('Location: index.php?route=proyectos'); exit;
    }
}
