<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($requestUri, '/api/monitoring') !== false) {
    require_once __DIR__ . '/monitoring.php';
} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan',
        'available_endpoints' => [
            'GET /api/monitoring' => 'Ambil semua data monitoring',
            'GET /api/monitoring/{id}' => 'Ambil detail monitoring',
            'POST /api/monitoring' => 'Tambah monitoring',
            'PUT /api/monitoring/{id}' => 'Update monitoring',
            'DELETE /api/monitoring/{id}' => 'Hapus monitoring'
        ]
    ]);
}
