<?php
require_once 'app/models/UserModel.php';

$userModel = new UserModel();

$name = "Administrador";
$email = "admin@admin.com";
$password = "123456";
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// 1. Crear usuario base
$userId = $userModel->create($name, $email, $hashedPassword);

if ($userId) {
    // 2. Vincular como empleado (para que aparezca en el sistema)
    $userModel->linkEmpleadoRecord($userId, $name, $email);
    
    // 3. Crear registro de líder (para permisos de administración)
    $userModel->createLiderForUser($userId, $name);
    
    echo "Usuario admin@admin.com creado con éxito como Líder.";
} else {
    echo "Error: El usuario ya existe o hubo un problema con la base de datos.";
}