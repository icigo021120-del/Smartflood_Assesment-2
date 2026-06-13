<?php
class MonitoringController {
    private $monitoringModel;

    public function __construct() {
        $this->monitoringModel = new MonitoringModel();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    private function handleUpload() {
        if (isset($_FILES['foto_bukti']) && $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                return ['error' => 'Format file tidak didukung. Gunakan jpg, jpeg, atau png.'];
            }
            $filename = 'flood_' . time() . '_' . uniqid() . '.' . $ext;
            $uploadDir = __DIR__ . '/../Uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $uploadDir . $filename)) {
                return ['filename' => $filename];
            }
            return ['error' => 'Gagal upload file.'];
        }
        return ['filename' => null];
    }

    public function index() {
        $this->requireLogin();
        $user_id = $_SESSION['user_id'];
        $monitoringList = $this->monitoringModel->getAllByUser($user_id);
        require_once __DIR__ . '/../Views/monitoring/index.php';
    }

    public function create() {
        $this->requireLogin();
        $error = '';
        require_once __DIR__ . '/../Views/monitoring/create.php';
    }

    public function store() {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=monitoring');
            exit;
        }
        $lokasi = trim($_POST['lokasi_sungai'] ?? '');
        $waktu = $_POST['waktu_pengukuran'] ?? '';
        $tinggi = floatval($_POST['tinggi_air'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        $error = '';
        if (empty($lokasi) || empty($waktu) || $tinggi < 0) {
            $error = 'Semua field wajib diisi dengan benar.';
            require_once __DIR__ . '/../Views/monitoring/create.php';
            return;
        }

        $upload = $this->handleUpload();
        if (isset($upload['error'])) {
            $error = $upload['error'];
            require_once __DIR__ . '/../Views/monitoring/create.php';
            return;
        }

        // --- 1. LOGIKA HITUNG STATUS OTOMATIS (STORE) ---
        if ($tinggi <= 50) {
        $status_banjir = 'Aman';
        } elseif ($tinggi <= 100) {
        $status_banjir = 'Waspada';
        } else {
         $status_banjir = 'Bahaya';
        }

        // --- 2. AMANKAN FORMAT WAKTU UNTUK MYSQL DATETIME ---
        $waktu_mysql = date('Y-m-d H:i:s', strtotime($waktu));

        $data = [
            'user_id'          => $_SESSION['user_id'],
            'lokasi_sungai'    => $lokasi,
            'waktu_pengukuran' => $waktu_mysql,
            'tinggi_air'       => $tinggi,
            'status_banjir'    => $status_banjir, // Disuntikkan langsung ke payload
            'deskripsi'        => $deskripsi,
            'foto_bukti'       => $upload['filename'] ?? ''
        ];

        if ($this->monitoringModel->create($data)) {
            header('Location: index.php?page=monitoring&success=1');
        } else {
            $error = 'Gagal menyimpan data.';
            require_once __DIR__ . '/../Views/monitoring/create.php';
        }
    }

    public function edit() {
        $this->requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $monitoring = $this->monitoringModel->getById($id);
        if (!$monitoring || $monitoring['user_id'] != $_SESSION['user_id']) {
            header('Location: index.php?page=monitoring');
            exit;
        }
        $error = '';
        require_once __DIR__ . '/../Views/monitoring/edit.php';
    }

    public function update() {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=monitoring');
            exit;
        }
        $id = intval($_POST['id'] ?? 0);
        $monitoring = $this->monitoringModel->getById($id);
        if (!$monitoring || $monitoring['user_id'] != $_SESSION['user_id']) {
            header('Location: index.php?page=monitoring');
            exit;
        }

        $lokasi = trim($_POST['lokasi_sungai'] ?? '');
        $waktu = $_POST['waktu_pengukuran'] ?? '';
        $tinggi = floatval($_POST['tinggi_air'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        $upload = $this->handleUpload();
        if (isset($upload['error'])) {
            $error = $upload['error'];
            require_once __DIR__ . '/../Views/monitoring/edit.php';
            return;
        }

        // Keep old file if no new upload
        $foto = $upload['filename'] ?? $monitoring['foto_bukti'];
        // Delete old file if new one uploaded
        if ($upload['filename'] && $monitoring['foto_bukti']) {
            $oldFile = __DIR__ . '/../Uploads/' . $monitoring['foto_bukti'];
            if (file_exists($oldFile)) unlink($oldFile);
        }

        // --- 1. LOGIKA HITUNG STATUS OTOMATIS (UPDATE) ---
        if ($tinggi <= 50) {
            $status_banjir = 'Aman';
        } elseif ($tinggi <= 100) {
            $status_banjir = 'Waspada';
        } else {
            $status_banjir = 'Bahaya';
        }

        // --- 2. AMANKAN FORMAT WAKTU UNTUK MYSQL DATETIME ---
        $waktu_mysql = date('Y-m-d H:i:s', strtotime($waktu));

        // Payload data baru dengan status_banjir yang sudah diperbarui
        $data = [
            'lokasi_sungai'    => $lokasi,
            'waktu_pengukuran' => $waktu_mysql,
            'tinggi_air'       => $tinggi,
            'status_banjir'    => $status_banjir, // Disuntikkan langsung ke payload update
            'deskripsi'        => $deskripsi,
            'foto_bukti'       => $foto
        ];

        if ($this->monitoringModel->update($id, $data)) {
            header('Location: index.php?page=monitoring&success=2');
        } else {
            $error = 'Gagal update data.';
            require_once __DIR__ . '/../Views/monitoring/edit.php';
        }
    }

    public function delete() {
        $this->requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $monitoring = $this->monitoringModel->getById($id);
        if ($monitoring && $monitoring['user_id'] == $_SESSION['user_id']) {
            $this->monitoringModel->delete($id);
        }
        header('Location: index.php?page=monitoring&success=3');
        exit;
    }
}