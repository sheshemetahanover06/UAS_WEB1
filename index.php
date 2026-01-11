<?php
// File: WEB_UAS/index.php
require_once __DIR__ . '/config/config.php';

// Routing sederhana
$controller = $_GET['controller'] ?? '';
$action = $_GET['action'] ?? 'dashboard';
$id = $_GET['id'] ?? 0;

// Map controller dan action
if (empty($controller)) {
    // Auth actions
    if (in_array($action, ['login', 'register', 'logout'])) {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        
        if (method_exists($authController, $action)) {
            $authController->$action();
        } else {
            $authController->login();
        }
    }
    // Dashboard actions
    elseif (in_array($action, ['dashboard', 'admin'])) {
        require_once __DIR__ . '/controllers/DashboardController.php';
        $dashboardController = new DashboardController();
        
        if (method_exists($dashboardController, $action)) {
            $dashboardController->$action();
        } else {
            $dashboardController->index();
        }
    }
    else {
        // Default to login if not authenticated
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        } else {
            header('Location: index.php?action=dashboard');
            exit();
        }
    }
} else {
    // Controller-based routing
    $controllerFile = __DIR__ . '/controllers/' . ucfirst($controller) . 'Controller.php';
    
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controllerClass = ucfirst($controller) . 'Controller';
        
        if (class_exists($controllerClass)) {
            $controllerInstance = new $controllerClass();
            
            $method = $action;
            if (!method_exists($controllerInstance, $method)) {
                $method = 'index';
            }
            
            // Pass ID if exists
            if ($id) {
                $controllerInstance->$method($id);
            } else {
                $controllerInstance->$method();
            }
        } else {
            die("Controller class not found!");
        }
    } else {
        die("Controller file not found!");
    }
}
?>