<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    protected $userModel;
    public function __construct(){
        $this->userModel = new UserModel();
    }

    public function showLogin()
    {
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function showRegister()
    {
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/register.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function register()
    {
        \GestorProyecto\Core\Csrf::verify();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        $passConfirm = $_POST['password_confirm'] ?? '';
        if (!$name || !$email || !$pass) {
            $_SESSION['error'] = 'Todos los campos son obligatorios.';
            header('Location: index.php?route=register'); exit;
        }
        if ($pass !== $passConfirm) {
            $_SESSION['error'] = 'Las contraseñas no coinciden.';
            header('Location: index.php?route=register'); exit;
        }
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'El email ya está registrado.';
            header('Location: index.php?route=register'); exit;
        }
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $userId = $this->userModel->create($name, $email, $hash);
        if ($userId) {
            // intentar crear un registro en empleado para poder asignar proyectos
            $this->userModel->linkEmpleadoRecord($userId, $name, $email);
            $_SESSION['success'] = 'Registro correcto, ahora inicie sesión.';
        } else {
            $_SESSION['error'] = 'No se pudo crear el usuario.';
        }
        header('Location: index.php?route=login'); exit;
    }

    public function login()
    {
        \GestorProyecto\Core\Csrf::verify();
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        $as = $_POST['as'] ?? $_GET['as'] ?? null; // 'empleado' or 'lider'
        if (!$email || !$pass) {
            $_SESSION['error'] = 'Email y contraseña son obligatorios.';
            header('Location: index.php?route=login'); exit;
        }
        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($pass, $user['password'])) {
            $_SESSION['error'] = 'Credenciales inválidas.';
            header('Location: index.php?route=login'); exit;
        }
        // Si se solicita un tipo de ingreso concreto, validarlo
        if ($as === 'empleado') {
            if (!$this->userModel->isEmpleado($user['id'])) {
                $_SESSION['error'] = 'Este usuario no está registrado como empleado.';
                header('Location: index.php?route=login'); exit;
            }
        } elseif ($as === 'lider') {
            if (!$this->userModel->isLider($user['id'])) {
                $_SESSION['error'] = 'Este usuario no está registrado como líder.';
                header('Location: index.php?route=login'); exit;
            }
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        // marcar roles en sesión
        $empleadoId = $this->userModel->getEmpleadoIdByUser($user['id']);
        $liderId = $this->userModel->getLiderIdByUser($user['id']);
        $_SESSION['is_empleado'] = !empty($empleadoId);
        $_SESSION['is_lider'] = !empty($liderId);
        $_SESSION['empleado_id'] = $empleadoId ?: null;
        $_SESSION['lider_id'] = $liderId ?: null;
        $_SESSION['is_admin'] = $this->userModel->isAdmin($user['id']);
        header('Location: index.php?route=dashboard'); exit;
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: index.php'); exit;
    }
}
