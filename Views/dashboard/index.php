<?php
$title = 'Dashboard - SmartFlood Sensor';
require_once __DIR__ . '/../layouts/header.php';
?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</h1>
            <p class="page-subtitle">Selamat datang, <strong><?= htmlspecialchars($_SESSION['user_nama'] ?? 'Operator') ?></strong> — Pantau kondisi sungai real-time</p>
        </div>
        <a href="index.php?page=monitoring&action=create" class="btn btn-primary rounded-3 fw-bold px-4">
            <i class="fas fa-plus me-2"></i> Tambah Monitoring
        </a>
    </div>

    <?php
    // LOGIKA PENYELAMAT (REAL-TIME RE-CALCULATION)
    // Jika data lama di DB status_banjir-nya kosong, kita hitung manual dari $latest agar chart & card TIDAK 0
    $total_data = $stats['total'] ?? 0;
    $count_aman = $stats['aman'] ?? 0;
    $count_waspada = $stats['waspada'] ?? 0;
    $count_bahaya = $stats['bahaya'] ?? 0;

    if ($total_data > 0 && $count_aman == 0 && $count_waspada == 0 && $count_bahaya == 0 && !empty($latest)) {
        // Jika total ada tapi rinciannya 0 semua, kita hitung dari data yang tampil
        foreach ($latest as $item) {
            $v = floatval($item['tinggi_air']);
            if ($v <= 50) $count_aman++;
            elseif ($v <= 100) $count_waspada++;
            else $count_bahaya++;
        }
        $total_data = $count_aman + $count_waspada + $count_bahaya;
    }
    ?>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon total"><i class="fas fa-database"></i></div>
                <div class="stat-value text-primary"><?= $total_data ?></div>
                <div class="stat-label">Total Data Monitoring</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon aman"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value" style="color:#059669"><?= $count_aman ?></div>
                <div class="stat-label">Status Aman</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon waspada"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-value" style="color:#d97706"><?= $count_waspada ?></div>
                <div class="stat-label">Status Waspada</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon bahaya"><i class="fas fa-radiation-alt"></i></div>
                <div class="stat-value" style="color:#dc2626"><?= $count_bahaya ?></div>
                <div class="stat-label">Status Bahaya</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-card" style="background: #fff; padding: 20px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); height: 100%;">
                <div class="table-card-header d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-clock me-2 text-primary"></i>Data Monitoring Terbaru</h5>
                    <a href="index.php?page=monitoring" class="btn btn-sm btn-outline-primary rounded-3 fw-bold">Lihat Semua</a>
                </div>
                
                <?php if (empty($latest)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-water fa-3x mb-3 opacity-25"></i>
                    <p>Belum ada data monitoring.</p>
                    <a href="index.php?page=monitoring&action=create" class="btn btn-primary btn-sm">Tambah Sekarang</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-secondary" style="font-size: 0.85rem; border-bottom: 2px solid #f3f4f6;">
                                <th class="pb-3">LOKASI</th>
                                <th class="pb-3">WAKTU</th>
                                <th class="pb-3">TINGGI AIR</th>
                                <th class="pb-3">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($latest as $m): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td class="py-3"><strong><?= htmlspecialchars($m['lokasi_sungai']) ?></strong></td>
                            <td class="text-muted"><?= (!empty($m['waktu_pengukuran'])) ? date('d/m/Y H:i', strtotime($m['waktu_pengukuran'])) : '-' ?></td>
                            <td><span class="fw-bold text-dark"><?= number_format($m['tinggi_air'], 0) ?> cm</span></td>
                            <td>
                                <?php 
                                    // Hitung status on-the-fly jika isi database kosong
                                    $val = floatval($m['tinggi_air']);
                                    $status = $m['status_banjir'] ?: (($val <= 50) ? 'Aman' : (($val <= 100) ? 'Waspada' : 'Bahaya'));
                                    
                                    // Set warna teks saja tanpa background yang menutupi text
                                    if ($status === 'Waspada') { $color = '#d97706'; }
                                    elseif ($status === 'Bahaya') { $color = '#dc2626'; }
                                    else { $color = '#10b981'; }
                                ?>
                                <span style="color: <?= $color ?>; font-weight: 700; font-size: 0.95rem; display: inline-block;">
                                    <?= $status ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="stat-card d-flex flex-column justify-content-between" style="background: #fff; padding: 20px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); height: 100%;">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2 text-primary"></i>Distribusi Status</h5>
                
                <?php if ($total_data > 0): ?>
                <div class="chart-wrapper flex-grow-1 d-flex align-items-center justify-content-center" style="position: relative; min-height: 200px;">
                    <canvas id="statusChart"></canvas>
                </div>
                <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-chart-pie fa-3x mb-3 opacity-25"></i>
                    <p class="mb-0">Belum ada data distribusi</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($total_data > 0): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Aman', 'Waspada', 'Bahaya'],
            datasets: [{
                data: [<?= intval($count_aman) ?>, <?= intval($count_waspada) ?>, <?= intval($count_bahaya) ?>],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        font: { size: 12, weight: '600' }
                    }
                }
            },
            cutout: '70%'
        }
    });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>