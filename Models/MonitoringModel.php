<?php
class MonitoringModel {
    private $conn;

    public function __construct() {
        $this->conn = getConnection();
    }

    // Fungsi ini tetap dipertahankan sebagai fallback atau jika API memerlukannya
    public function getStatusFromHeight($tinggi_air) {
        $v = floatval($tinggi_air);
        if ($v <= 50) return 'Aman';
        if ($v <= 100) return 'Waspada';
        return 'Bahaya';
    }

    public function getAllByUser($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT m.*, u.nama as operator_nama FROM monitoring m 
             JOIN users u ON m.user_id = u.id 
             WHERE m.user_id = ? ORDER BY m.waktu_pengukuran DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll() {
        $result = $this->conn->query(
            "SELECT m.*, u.nama as operator_nama FROM monitoring m 
             JOIN users u ON m.user_id = u.id 
             ORDER BY m.waktu_pengukuran DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM monitoring WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        // Mengambil data bersih dari array payload Controller
        $userId    = intval($data['user_id']);
        $lokasi    = $data['lokasi_sungai'];
        $waktu     = $data['waktu_pengukuran'];
        $tinggi    = floatval($data['tinggi_air']); // Simpan sebagai float/double asli
        $status    = $data['status_banjir'] ?? $this->getStatusFromHeight($tinggi); // Ambil dari controller, jika kosong hitung otomatis
        $deskripsi = $data['deskripsi'] ?? '';
        $foto      = $data['foto_bukti'] ?? '';

        $stmt = $this->conn->prepare(
            "INSERT INTO monitoring (user_id, lokasi_sungai, waktu_pengukuran, tinggi_air, status_banjir, deskripsi, foto_bukti) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        
        // Menggunakan "idsssss" -> 'd' berarti Double/Float untuk tinggi_air
        $stmt->bind_param("idsssss",
            $userId, $lokasi, $waktu, $tinggi, $status, $deskripsi, $foto
        );
        return $stmt->execute();
    }

    public function update($id, $data) {
        // Mengambil data bersih dari array payload Controller
        $lokasi    = $data['lokasi_sungai'];
        $waktu     = $data['waktu_pengukuran'];
        $tinggi    = floatval($data['tinggi_air']); // Simpan sebagai float/double asli
        $status    = $data['status_banjir'] ?? $this->getStatusFromHeight($tinggi); // Ambil dari controller, jika kosong hitung otomatis
        $deskripsi = $data['deskripsi'] ?? '';
        $foto      = $data['foto_bukti'] ?? '';
        $idInt     = intval($id);

        $stmt = $this->conn->prepare(
            "UPDATE monitoring SET lokasi_sungai=?, waktu_pengukuran=?, tinggi_air=?, 
             status_banjir=?, deskripsi=?, foto_bukti=? WHERE id=?"
        );
        
        // Menggunakan "ssdsssi" -> 'd' berarti Double/Float untuk tinggi_air, 'i' untuk ID di akhir WHERE
        $stmt->bind_param("ssdsssi",
            $lokasi, $waktu, $tinggi, $status, $deskripsi, $foto, $idInt
        );
        return $stmt->execute();
    }

    public function delete($id) {
        $data = $this->getById($id);
        if ($data && $data['foto_bukti']) {
            $filePath = __DIR__ . '/../Uploads/' . $data['foto_bukti'];
            if (file_exists($filePath)) unlink($filePath);
        }
        $stmt = $this->conn->prepare("DELETE FROM monitoring WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getStatsByUser($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status_banjir = 'Aman' THEN 1 ELSE 0 END) as aman,
                SUM(CASE WHEN status_banjir = 'Waspada' THEN 1 ELSE 0 END) as waspada,
                SUM(CASE WHEN status_banjir = 'Bahaya' THEN 1 ELSE 0 END) as bahaya
             FROM monitoring WHERE user_id = ?"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getLatestByUser($user_id, $limit = 5) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM monitoring WHERE user_id = ? ORDER BY waktu_pengukuran DESC LIMIT ?"
        );
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}