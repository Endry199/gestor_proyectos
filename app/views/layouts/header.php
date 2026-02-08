<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Gestor de Proyectos - Sistema Empresarial</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* CSS PROFESIONAL EMPRESARIAL - HEADER Y LAYOUT */
        
        /* Variables de diseño corporativo */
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
        
        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header corporativo */
        .site-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        /* Navegación profesional */
        .site-header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 70px;
        }
        
        .site-header nav a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            margin: 0 5px;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .site-header nav a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }
        
        .site-header nav a:active {
            transform: translateY(0);
        }
        
        /* Indicador de usuario */
        .site-header nav a:last-child {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 2px solid var(--accent-color);
            padding-left: 25px;
            margin-left: 15px;
        }
        
        .site-header nav a:last-child:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        /* Sistema de alertas */
        .alert {
            max-width: 1200px;
            margin: 0 auto 15px;
            padding: 15px 25px;
            border-radius: var(--border-radius);
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideDown 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .alert:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
        }
        
        .alert-error {
            background-color: #fee;
            color: var(--danger-color);
            border: 1px solid #f5c6cb;
        }
        
        .alert-error:before {
            background-color: var(--danger-color);
        }
        
        .alert-success {
            background-color: #d4edda;
            color: var(--success-color);
            border: 1px solid #c3e6cb;
        }
        
        .alert-success:before {
            background-color: var(--success-color);
        }
        
        /* Contenedor principal */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            flex: 1;
            width: 100%;
        }
        
        /* Animaciones */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .site-header nav {
                flex-direction: column;
                height: auto;
                padding: 15px;
            }
            
            .site-header nav a {
                width: 100%;
                margin: 5px 0;
                text-align: center;
                justify-content: center;
            }
            
            .site-header nav a:last-child {
                border-left: none;
                border-top: 2px solid var(--accent-color);
                padding-top: 15px;
                margin-top: 10px;
            }
            
            .alert {
                margin: 10px auto;
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .container {
                margin: 20px auto;
                padding: 0 15px;
            }
        }
        
        @media (max-width: 480px) {
            .site-header nav a {
                padding: 10px 15px;
                font-size: 14px;
            }
            
            .container {
                margin: 15px auto;
                padding: 0 10px;
            }
        }
        
        /* Efectos de hover mejorados */
        .site-header nav a::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: var(--accent-color);
            transition: var(--transition);
            transform: translateX(-50%);
        }
        
        .site-header nav a:hover::after {
            width: 60%;
        }
        
        /* Logo o título del sistema (opcional - puedes agregarlo) */
        .site-header .brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .site-header .brand::before {
            content: '📊';
            font-size: 1.8rem;
        }
    </style>
    <script src="js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <nav>
        <a href="index.php?route=dashboard" class="brand">GestorProject</a>
            <div class="nav-links">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <a href="index.php?route=dashboard">📊 Panel de Inicio</a>
                    <a href="index.php?route=proyectos">📁 Proyectos</a>
                    <a href="index.php?route=logout">🚪 Cerrar sesión (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
                <?php else: ?>
                    <a href="index.php">🏠 Inicio</a>
                    <a href="index.php?route=login">🔑 Iniciar sesión</a>
                    <a href="index.php?route=register">📝 Registro</a>
                <?php endif; ?>
            </div>
    </nav>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <span>⚠️ <?php echo htmlspecialchars($_SESSION['error']); ?></span>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">×</button>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <span>✅ <?php echo htmlspecialchars($_SESSION['success']); ?></span>
            <button class="alert-close" onclick="this.parentElement.style.display='none'">×</button>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
</header>
<main class="container">