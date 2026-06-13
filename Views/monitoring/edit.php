<?php
$title = 'Edit Monitoring - SmartFlood Sensor';
require_once __DIR__ . '/../layouts/header.php';
?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="fas fa-edit me-2 text-warning"></i>Edit Data Monitoring</h1>
            <p class="page-subtitle">Perbarui data ketinggian air sungai</p>
        </div>
        <a href="index.php?page=monitoring" class="btn btn-outline-secondary rounded-3">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" style="max-width:800px;">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="index.php?page=monitoring&action=update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $monitoring['id'] ?>">

            <div class="form-section-title"><i class="fas fa-map-pin me-2"></i>Informasi Lokasi</div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Lokasi Sungai / Titik Pengukuran <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_sungai" class="form-control"
                           value="<?= htmlspecialchars($monitoring['lokasi_sungai']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Waktu Pengukuran <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_pengukuran" class="form-control"
                           value="<?= date('Y-m-d\TH:i', strtotime($monitoring['waktu_pengukuran'])) ?>" required>
                </div>
            </div>

            <div class="form-section-title"><i class="fas fa-water me-2"></i>Data Ketinggian Air</div>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Tinggi Air (cm) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi_air" id="tinggi_air" class="form-control"
                           min="0" step="0.1"
                           value="<?= $monitoring['tinggi_air'] ?>" required
                           oninput="updateStatus(this.value)">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status Banjir (Otomatis)</label>
                    <div id="status-preview" class="height-indicator">
                        <span id="status-text">-</span>
                    </div>
                </div>
            </div>

            <div class="form-section-title"><i class="fas fa-clipboard me-2"></i>Detail & Dokumentasi</div>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label">Deskripsi Kondisi Lapangan</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($monitoring['deskripsi']) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Bukti (Biarkan kosong jika tidak ganti)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png">
                    <?php if ($monitoring['foto_bukti']): ?>
                    <div class="mt-2 d-flex align-items-center gap-2">
                        <i class="fas fa-image text-muted"></i>
                        <span class="text-muted" style="font-size:13px;">File saat ini: <?= htmlspecialchars($monitoring['foto_bukti']) ?></span>
                        <a href="Uploads/<?= htmlspecialchars($monitoring['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-2">Lihat</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-warning rounded-3 fw-bold px-5 py-2 text-white">
                    <i class="fas fa-save me-2"></i> Update Data
                </button>
                <a href="index.php?page=monitoring" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function updateStatus(val) {
    const v = parseFloat(val);
    const el = document.getElementById('status-text');
    const preview = document.getElementById('status-preview');
    if (isNaN(v) || val === '') {
        el.textContent = '-';
        preview.style.background = '#f0f4f8';
    } else if (v <= 50) {
        el.innerHTML = '<span class="badge-status badge-aman">Aman</span>';
        preview.style.background = '#d1fae5';
    } else if (v <= 100) {
        el.innerHTML = '<span class="badge-status badge-waspada">Waspada</span>';
        preview.style.background = '#fef3c7';
    } else {
        el.innerHTML = '<span class="badge-status badge-bahaya">Bahaya</span>';
        preview.style.background = '#fee2e2';
    }
}
updateStatus(document.getElementById('tinggi_air').value);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
