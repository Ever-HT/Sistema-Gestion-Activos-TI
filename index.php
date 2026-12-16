<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '0');
session_start();
date_default_timezone_set('America/La_Paz');
require_once 'config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Protección de rutas
if (!in_array($page, ['login', 'demo-login'], true) && !isset($_SESSION['NombreUsuario'])) {
    header('Location: index.php?page=login');
    exit();
}

// Rutas del sistema
switch ($page) {
    case 'login':
        require_once 'src/Auth/LoginController.php';
        require_once 'views/auth/login.php';
        break;

    case 'demo-login':
        require_once 'src/Auth/LoginController.php';
        iniciarSesionDemo($pdo);
        header('Location: index.php?page=dashboard');
        exit();

    case 'dashboard':
        // El dashboard la vista principal
        require_once 'views/dashboard/main.php';
        break;
        
    case 'assets':
        require_once 'src/Inventory/AssetModel.php'; 
        require_once 'src/Controller/AssetController.php';
        
        $controller = new AssetController($pdo);

        if (isset($_GET['action'])) {
            if ($_GET['action'] == 'save') {
                $controller->guardar();
            } elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
                $controller->eliminar($_GET['id']);
            }elseif ($_GET['action'] == 'reporte') { 
        
                $controller->generarReportePdf();
            }
            
        }
        
        $listaActivos = $controller->index();
        
        require_once 'src/Inventory/UbicacionModel.php';
        $ubicacionModel = new UbicacionModel($pdo);
        $listaUbicaciones = $ubicacionModel->listarUbicaciones();
        
        require_once 'views/dashboard/main.php'; 
        break;

    case 'users':
        require_once 'src/Inventory/UsuarioModel.php'; 
        require_once 'src/Controller/UsuarioController.php';        
        
        $controller = new UsuarioController($pdo);
        
        $action = $_GET['action'] ?? ''; 
        
        if ($action == 'save') {
            $controller->guardar();
        } elseif ($action == 'delete' && isset($_GET['id'])) {
            $controller->eliminar($_GET['id']);
        } elseif ($action == 'reporte') { 
            $controller->generarReportePdf();
        }
        
        $datosUsuarios = $controller->index();
        $listaUsuarios = $datosUsuarios['listaUsuarios'];
        $listaAreas = $datosUsuarios['listaAreas'];
        
        require_once 'views/dashboard/main.php'; 
        break;    

    case 'locations':
        require_once 'src/Inventory/UbicacionModel.php';
        require_once 'src/Controller/UbicacionController.php';
        $controller = new UbicacionController($pdo);
        $action = $_GET['action'] ?? '';
        if ($action === 'save') {
            $controller->guardar();
        } elseif ($action === 'delete' && isset($_GET['id'])) {
            $controller->eliminar($_GET['id']);
        }
        $listaUbicaciones = $controller->index();
        require_once 'views/dashboard/main.php';
        break;

    case 'transfers':
        require_once 'src/Inventory/TraspasoModel.php'; 
        require_once 'src/Controller/TraspasoController.php';
        
        $controller = new TraspasoController($pdo);
        
        if (isset($_GET['action'])) {
            switch($_GET['action']) {
                case 'save':
                    $controller->guardar();
                    break;
                case 'update': 
                    $controller->actualizar();
                    break;
                case 'approve':
                    if (isset($_GET['id'])) $controller->aprobar($_GET['id']);
                    break;
                case 'reject':
                    if (isset($_GET['id'])) $controller->rechazar($_GET['id']);
                    break;
                case 'delete':
                    if (isset($_GET['id'])) $controller->eliminar($_GET['id']);
                    break;
                case 'reporte':
                    $controller->generarReportePdf();
                    break;    
            }
        }        
        
        $listaTraspasos = $controller->index();
        $datosFormulario = $controller->obtenerDatosFormulario();
        
        require_once 'views/dashboard/main.php'; 
        break;

    case 'maintenance':
        require_once 'src/Inventory/MantenimientoModel.php'; 
        require_once 'src/Controller/MantenimientoController.php';
        
        $controller = new MantenimientoController($pdo);
        
        if (isset($_GET['action'])) {
            switch($_GET['action']) {
                case 'save':
                    $controller->guardar();
                    break;
                case 'update': 
                    $controller->actualizar(); 
                    break;
                case 'delete':
                    if (isset($_GET['id'])) {
                        $controller->eliminar($_GET['id']);
                    }
                    break;
                case 'reporte': 
                    if (method_exists($controller, 'generarReportePdf')) {
                        $controller->generarReportePdf();
                    }
                    break;
            }
        }
        
        $listaMantenimientos = $controller->index();
        $listaActivos = $controller->getActivos();
        $listaUsuarios = $controller->getUsuarios();
        $listaTipoMantenimiento = $controller->getTipoMantenimiento();
        require_once 'views/dashboard/main.php'; 
        break;  

    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        exit();
        break;

    default:
        header('Location: index.php?page=dashboard');
        exit();
        break;
  
}
?>
