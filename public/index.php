<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

// 2. Inicializa Dotenv
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$route = $_GET['route'] ?? '';

switch ($route) {
    case 'register':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $c = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $c->register(); else $c->showRegister();
        break;
    case 'login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $c = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $c->login(); else $c->showLogin();
        break;
    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $c = new AuthController(); $c->logout(); break;
    case 'dashboard':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        $d = new DashboardController(); $d->index(); break;
    case 'leader_requests':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        $d = new DashboardController(); $d->showLeaderRequests(); break;            
    case 'request_leader':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        $d = new DashboardController(); $d->requestLeader(); break;      
    case 'approve_leader_request':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        $d = new DashboardController(); $d->approveLeader(); break;             
    case 'proyectos':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->index(); break;
    case 'proyecto_create':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->create(); break;
    case 'proyecto_edit':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->edit(); break;
    case 'proyecto_show':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->show(); break;
    case 'proyecto_add_member':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->addMember(); break;
    case 'proyecto_remove_member':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->removeMember(); break;
    case 'proyecto_set_lider':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->setLider(); break;
    case 'proyecto_delete_empleado':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->deleteEmpleado(); break;
    case 'proyecto_complete':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->complete(); break;
    case 'proyecto_create_lider':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->createLider(); break;
    case 'proyecto_create_empleado':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->createEmpleado(); break;
    case 'proyecto_create_task':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->createTask(); break;
    case 'proyecto_mark_task':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->markTask(); break;
    case 'admin_demote':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        $d = new DashboardController(); $d->adminDemote(); break;
    case 'reports_pdf':
        require_once __DIR__ . '/../app/controllers/ReportController.php';
        $r = new ReportController(); $r->pdfAll(); break;
    case 'reports_excel':
        require_once __DIR__ . '/../app/controllers/ReportController.php';
        $r = new ReportController(); $r->excelFiltered(); break;
    case 'proyecto_delete':
        require_once __DIR__ . '/../app/controllers/ProyectoController.php';
        $p = new ProyectoController(); $p->delete(); break;
    default:
        // LANDING PAGE PROFESIONAL
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>GestorProject</title>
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
            --border-radius: 12px;
            --box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
        }
        
        .landing-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header mejorado */
        .landing-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 25px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .landing-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.1;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            background: rgba(255, 255, 255, 0.2);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-title {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .logo-subtitle {
            color: white;
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        /* Hero Section */
        .hero-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M0,0 L1000,0 L1000,100 L0,100" fill="white"/></svg>') no-repeat bottom;
            background-size: 100% 100px;
        }
        
        .hero-content {
            max-width: 800px;
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 20px;
            line-height: 1.2;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-description {
            font-size: 1.2rem;
            color: var(--gray-medium);
            margin-bottom: 40px;
            line-height: 1.8;
        }
        
        /* Cards de acceso */
        .access-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .access-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px 30px;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .access-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--accent-color);
        }
        
        .access-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary-color) 0%, var(--accent-color) 100%);
        }
        
        .card-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: block;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .card-description {
            color: var(--gray-medium);
            margin-bottom: 25px;
            line-height: 1.6;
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
            min-width: 180px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45, 107, 203, 0.3);
        }
        
        .btn-employee {
            background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
            color: white;
        }
        
        .btn-leader {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            color: white;
        }
        
        .btn-outline {
            background: transparent;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
        }
        
        .btn-outline:hover {
            background: var(--secondary-color);
            color: white;
        }
        
        /* Footer del landing */
        .landing-footer {
            background: var(--primary-color);
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-top: auto;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: white;
            text-decoration: underline;
        }
        
        .copyright {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            margin-top: 20px;
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-description {
                font-size: 1.1rem;
            }
            
            .access-cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .access-card {
                padding: 30px 20px;
            }
            
            .btn {
                min-width: 100%;
                padding: 16px;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .logo-title {
                font-size: 1.5rem;
            }
            
            .logo-icon {
                width: 50px;
                height: 50px;
                font-size: 2rem;
            }
        }
        
        /* Mensaje de bienvenida */
        .welcome-message {
            max-width: 600px;
            margin: 0 auto 40px;
            padding: 25px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--accent-color);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .feature-item {
            text-align: center;
            padding: 20px;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
            animation: float 3s ease-in-out infinite;
        }
        
        .feature-item:nth-child(2) .feature-icon {
            animation-delay: 0.5s;
        }
        
        .feature-item:nth-child(3) .feature-icon {
            animation-delay: 1s;
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <header class="landing-header">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <div class="logo-icon">📊</div>
                    <div class="logo-text">
                        <div class="logo-title">GestorProject</div>
                        <div class="logo-subtitle">Sistema de Gestión Empresarial</div>
                    </div>
                </a>
            </div>
        </header>
        
        <main class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Gestión Proyectos</h1>
                <p class="hero-description">
                    Optimice la productividad de su equipo con nuestra plataforma de gestión de proyectos. 
                    Asigne tareas, supervise el progreso y mantenga todos sus proyectos organizados en un solo lugar.
                </p>
                
                <div class="welcome-message">
                    <h2 style="color: var(--primary-color); margin-bottom: 15px;">👋 Bienvenido al Sistema</h2>
                    <p style="margin-bottom: 20px;">Seleccione su rol para acceder al sistema:</p>
                    
                    <div class="access-cards">
                        <div class="access-card">
                            <div class="card-icon">👤</div>
                            <h3 class="card-title">Acceso Empleado</h3>
                            <p class="card-description">
                                Visualice sus tareas asignadas, actualice estados y manténgase al día con los proyectos.
                            </p>
                            <a href="index.php?route=login&as=empleado" class="btn btn-employee">
                                👤 Ingresar como Empleado
                            </a>
                        </div>
                        
                        <div class="access-card">
                            <div class="card-icon">👑</div>
                            <h3 class="card-title">Acceso Líder</h3>
                            <p class="card-description">
                                Gestione proyectos completos, asigne recursos y supervise el progreso del equipo.
                            </p>
                            <a href="index.php?route=login&as=lider" class="btn btn-leader">
                                👑 Ingresar como Líder
                            </a>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px; text-align: center;">
                        <p style="margin-bottom: 15px; color: var(--gray-medium);">¿No tienes una cuenta?</p>
                        <a href="index.php?route=register" class="btn btn-outline">
                            📝 Registrarse en el Sistema
                        </a>
                    </div>
                </div>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">📋</div>
                        <h4>Gestión de Proyectos</h4>
                        <p style="color: var(--gray-medium); font-size: 0.9rem;">Organice y supervise todos sus proyectos</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">👥</div>
                        <h4>Equipos Colaborativos</h4>
                        <p style="color: var(--gray-medium); font-size: 0.9rem;">Trabaje en equipo de manera eficiente</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📈</div>
                        <h4>Reportes</h4>
                        <p style="color: var(--gray-medium); font-size: 0.9rem;">Métricas y análisis</p>
                    </div>
                </div>
            </div>
        </main>
        
        <footer class="landing-footer">
            <div class="footer-content">
                <div class="footer-links">
                    <a href="#">📞 Contacto</a>
                    <a href="#">ℹ️ Acerca de</a>
                    <a href="#">📄 Términos</a>
                    <a href="#">🔒 Privacidad</a>
                </div>
                <div class="copyright">
                    © <?php echo date('Y'); ?> GestorProject - Sistema de Gestión de Proyectos. Todos los derechos reservados.
                </div>
            </div>
        </footer>
    </div>
    <?php
    break;
}
?>
</body>
</html>