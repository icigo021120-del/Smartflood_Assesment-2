<?php
class DashboardController {
    private $monitoringModel;

    public function __construct() {
        $this->monitoringModel = new MonitoringModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $user_id = $_SESSION['user_id'];
        $stats = $this->monitoringModel->getStatsByUser($user_id);
        $latest = $this->monitoringModel->getLatestByUser($user_id, 5);
        require_once __DIR__ . '/../Views/dashboard/index.php';
    }
}
