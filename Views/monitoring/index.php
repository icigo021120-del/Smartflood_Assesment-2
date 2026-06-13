<?php
$title = 'Data Monitoring - SmartFlood Sensor';
require_once __DIR__ . '/../layouts/header.php';
?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Data Monitoring</h1>
            <p class="page-subtitle">Daftar seluruh data monitoring ketinggian air sungai Anda</p>
        </div>
        <a href="index.php?page=monitoring&action=create" class="btn btn-primary rounded-3 fw-bold px-4">
            <i class="fas fa-plus me-2"></i> Tambah Monitoring
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <?php
        $msgs = ['1'=>'Data monitoring berhasil ditambahkan!', '2'=>'Data monitoring berhasil diperbarui!', '3'=>'Data monitoring berhasil dihapus!'];
        $msg = $msgs[$_GET['success']] ?? '';
    ?>
    <?php if ($msg): ?>
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
        <i class="fas fa-check-circle"></i> <?= $msg ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div class="table-card" style="background: #fff; padding: 20px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
        <div class="table-card-header d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i>Semua Data Monitoring</h5>
            <span class="badge bg-primary rounded-pill fw-bold px-3 py-2"><?= count($monitoringList) ?> data</span>
        </div>
        
        <?php if (empty($monitoringList)): ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-water fa-3x mb-3 opacity-25"></i>
            <p class="mb-2">Belum ada data monitoring.</p>
            <a href="index.php?page=monitoring&action=create" class="btn btn-primary btn-sm">Tambah Sekarang</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-secondary" style="font-size: 0.85rem; border-bottom: 2px solid #f3f4f6;">
                        <th class="pb-3">NO</th>
                        <th class="pb-3">LOKASI SUNGAI</th>
                        <th class="pb-3">WAKTU PENGUKURAN</th>
                        <th class="pb-3">TINGGI AIR</th>
                        <th class="pb-3">STATUS BANJIR</th>
                        <th class="pb-3">DESKRIPSI</th>
                        <th class="pb-3">FOTO BUKTI</th>
                        <th class="pb-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($monitoringList as $i => $m): ?>
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <td class="text-muted py-3"><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($m['lokasi_sungai']) ?></strong></td>
                    <td class="text-muted"><?= (!empty($m['waktu_pengukuran'])) ? date('d/m/Y H:i', strtotime($m['waktu_pengukuran'])) : '-' ?></td>
                    <td><span class="fw-bold text-dark"><?= number_format($m['tinggi_air'], 0) ?> cm</span></td>
<td>
    <?php 
        // 1. Ambil nilai mentah dari database & bersihkan spasi
        $dbStatus = isset($m['status_banjir']) ? trim($m['status_banjir']) : '';
        $val = floatval($m['tinggi_air']);
        
        // 2. Jika status di DB kosong/null, gunakan kalkulasi otomatis berdasarkan tinggi air
        if (empty($dbStatus)) {
            if ($val <= 50) {
                $status = 'Aman';
            } elseif ($val <= 100) {
                $status = 'Waspada';
            } else {
                $status = 'Bahaya';
            }
        } else {
            $status = $dbStatus;
        }
        
        // 3. Cek kondisi menggunakan strtolower agar tidak sensitif terhadap huruf kapital/kecil
        $checkStatus = strtolower($status);
        if ($checkStatus === 'waspada') {
            $color = '#d97706'; // Amber / Oranye Tua
        } elseif ($checkStatus === 'bahaya') {
            $color = '#dc2626'; // Merah
        } else {
            $status = 'Aman';   // Memastikan jika ada data aneh, default-nya tetap Aman
            $color = '#10b981'; // Hijau
        }
    ?>
    <span style="color: <?= $color ?>; font-weight: 700; font-size: 0.95rem; display: inline-block;">
        <?= $status ?>
    </span>
</td>
                    <td style="max-width:180px;">
                        <span class="text-truncate d-block text-muted" style="max-width:180px;" title="<?= htmlspecialchars($m['deskripsi']) ?>">
                            <?= htmlspecialchars($m['deskripsi']) ?: '-' ?>
                        </span>
                    </td>
                    <td>
                        <?php if (!empty($m['foto_bukti'])): ?>
                        <a href="Uploads/<?= htmlspecialchars($m['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3">
                            <i class="fas fa-image me-1"></i> Lihat
                        </a>
                        <?php else: ?>
                        <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="index.php?page=monitoring&action=edit&id=<?= $m['id'] ?>" 
                               class="btn btn-sm btn-warning rounded-3 text-white fw-bold">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?page=monitoring&action=delete&id=<?= $m['id'] ?>"
                               class="btn btn-sm btn-danger rounded-3 fw-bold"
                               onclick="return confirm('Hapus data monitoring ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>