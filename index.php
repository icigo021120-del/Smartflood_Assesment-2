<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/UserModel.php';
require_once __DIR__ . '/Models/MonitoringModel.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';
require_once __DIR__ . '/Controllers/MonitoringController.php';

// Simple router
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

$authController = new AuthController();
$dashboardController = new DashboardController();
$monitoringController = new MonitoringController();

// Route mapping
switch ($page) {
    case 'register':
        $authController->register();
        break;
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        $dashboardController->index();
        break;
    case 'monitoring':
        switch ($action) {
            case 'create':
                $monitoringController->create();
                break;
            case 'store':
                $monitoringController->store();
                break;
            case 'edit':
                $monitoringController->edit();
                break;
            case 'update':
                $monitoringController->update();
                break;
            case 'delete':
                $monitoringController->delete();
                break;
            default:
                $monitoringController->index();
        }
        break;
    default:
        $authController->login();
}
