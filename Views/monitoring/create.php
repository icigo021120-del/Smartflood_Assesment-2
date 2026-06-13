<?php
$title = 'Tambah Monitoring - SmartFlood Sensor';
require_once __DIR__ . '/../layouts/header.php';
?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Data Monitoring</h1>
            <p class="page-subtitle">Input data ketinggian air sungai baru</p>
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
        <form method="POST" action="index.php?page=monitoring&action=store" enctype="multipart/form-data">
            <div class="form-section-title"><i class="fas fa-map-pin me-2"></i>Informasi Lokasi</div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Lokasi Sungai / Titik Pengukuran <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_sungai" class="form-control" 
                           placeholder="cth: Sungai Citarum - Pos Nanjung"
                           value="<?= htmlspecialchars($_POST['lokasi_sungai'] ?? '') ?>" required>
                    <div class="form-text">Contoh: Sungai Citarum, Sungai Cisangkuy, Sungai Cikapundung</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Waktu Pengukuran <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_pengukuran" class="form-control"
                           value="<?= htmlspecialchars($_POST['waktu_pengukuran'] ?? date('Y-m-d\TH:i')) ?>" required>
                </div>
            </div>

            <div class="form-section-title"><i class="fas fa-water me-2"></i>Data Ketinggian Air</div>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Tinggi Air (cm) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi_air" id="tinggi_air" class="form-control" 
                           placeholder="0" min="0" step="0.1"
                           value="<?= htmlspecialchars($_POST['tinggi_air'] ?? '') ?>" required
                           oninput="updateStatus(this.value)">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status Banjir (Otomatis)</label>
                    <div id="status-preview" class="height-indicator">
                        <i class="fas fa-info-circle me-2 text-muted"></i>
                        <span id="status-text">Masukkan tinggi air</span>
                    </div>
                    <div class="form-text">Ditentukan otomatis: ≤50cm=Aman, 51-100cm=Waspada, &gt;100cm=Bahaya</div>
                </div>
            </div>

            <div class="form-section-title"><i class="fas fa-clipboard me-2"></i>Detail & Dokumentasi</div>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label">Deskripsi Kondisi Lapangan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" 
                              placeholder="Jelaskan kondisi lapangan secara singkat..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Bukti <span class="text-danger">*</span></label>
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
                    <div class="form-text">Format: JPG, JPEG, PNG</div>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary rounded-3 fw-bold px-5 py-2">
                    <i class="fas fa-save me-2"></i> Simpan Data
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
    preview.className = 'height-indicator';
    if (isNaN(v) || val === '') {
        el.textContent = 'Masukkan tinggi air';
        preview.style.background = '#f0f4f8';
    } else if (v <= 50) {
        el.innerHTML = '<span class="badge-status badge-aman">Aman</span> (0–50 cm)';
        preview.style.background = '#d1fae5';
    } else if (v <= 100) {
        el.innerHTML = '<span class="badge-status badge-waspada">Waspada</span> (51–100 cm)';
        preview.style.background = '#fef3c7';
    } else {
        el.innerHTML = '<span class="badge-status badge-bahaya">Bahaya</span> (&gt;100 cm)';
        preview.style.background = '#fee2e2';
    }
}
// Init on load
updateStatus(document.getElementById('tinggi_air').value);
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
