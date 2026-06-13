<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Models/MonitoringModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

$method = $_SERVER['REQUEST_METHOD'];

// Parse URI: /smartflood_sensor/api/monitoring or /smartflood_sensor/api/monitoring/{id}
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($requestUri, '/'));

// Find 'monitoring' in parts
$idx = array_search('monitoring', $parts);
$id = ($idx !== false && isset($parts[$idx + 1]) && is_numeric($parts[$idx + 1])) ? (int)$parts[$idx + 1] : null;

$model = new MonitoringModel();

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

function getInput() {
    $body = file_get_contents('php://input');
    $data = json_decode($body, true);
    if (!$data) $data = $_POST;
    return $data;
}

switch ($method) {
    case 'GET':
        if ($id) {
            $row = $model->getById($id);
            if (!$row) respond(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            respond(['success' => true, 'data' => $row]);
        } else {
            $rows = $model->getAll();
            respond(['success' => true, 'total' => count($rows), 'data' => $rows]);
        }
        break;

case 'POST':
        $data = getInput();
        $required = ['user_id', 'lokasi_sungai', 'waktu_pengukuran', 'tinggi_air'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                respond(['success' => false, 'message' => "Field '$field' wajib diisi"], 422);
            }
        }

        // HITUNG STATUS SECARA OTOMATIS BERDASARKAN TINGGI AIR SEBELUM MASUK PAYLOAD
        $tinggi_air = floatval($data['tinggi_air']);
        if ($tinggi_air <= 50) {
            $status_banjir = 'Aman';
        } elseif ($tinggi_air <= 100) {
            $status_banjir = 'Waspada';
        } else {
            $status_banjir = 'Bahaya';
        }

        $payload = [
            'user_id' => (int)$data['user_id'],
            'lokasi_sungai' => $data['lokasi_sungai'],
            'waktu_pengukuran' => $data['waktu_pengukuran'],
            'tinggi_air' => $tinggi_air,
            'status_banjir' => $status_banjir, // <-- Disuntikkan ke sini
            'deskripsi' => $data['deskripsi'] ?? '',
            'foto_bukti' => $data['foto_bukti'] ?? ''
        ];
        if ($model->create($payload)) {
            respond(['success' => true, 'message' => 'Data monitoring berhasil ditambahkan'], 201);
        }
        respond(['success' => false, 'message' => 'Gagal menyimpan data'], 500);
        break;

    case 'PUT':
    case 'PATCH':
        if (!$id) respond(['success' => false, 'message' => 'ID wajib disertakan'], 400);
        $existing = $model->getById($id);
        if (!$existing) respond(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $data = getInput();
        $tinggi_air = floatval($data['tinggi_air'] ?? $existing['tinggi_air']);
        
        // HITUNG ULANG STATUS UNTUK PROSES UPDATE
        if ($tinggi_air <= 50) {
            $status_banjir = 'Aman';
        } elseif ($tinggi_air <= 100) {
            $status_banjir = 'Waspada';
        } else {
            $status_banjir = 'Bahaya';
        }

        $payload = [
            'lokasi_sungai' => $data['lokasi_sungai'] ?? $existing['lokasi_sungai'],
            'waktu_pengukuran' => $data['waktu_pengukuran'] ?? $existing['waktu_pengukuran'],
            'tinggi_air' => $tinggi_air,
            'status_banjir' => $status_banjir, // <-- Disuntikkan ke sini
            'deskripsi' => $data['deskripsi'] ?? $existing['deskripsi'],
            'foto_bukti' => $data['foto_bukti'] ?? $existing['foto_bukti']
        ];
        if ($model->update($id, $payload)) {
            respond(['success' => true, 'message' => 'Data monitoring berhasil diperbarui']);
        }
        respond(['success' => false, 'message' => 'Gagal memperbarui data'], 500);
        break;

    case 'DELETE':
        if (!$id) respond(['success' => false, 'message' => 'ID wajib disertakan'], 400);
        $existing = $model->getById($id);
        if (!$existing) respond(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        if ($model->delete($id)) {
            respond(['success' => true, 'message' => 'Data monitoring berhasil dihapus']);
        }
        respond(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        break;

    default:
        respond(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
}
