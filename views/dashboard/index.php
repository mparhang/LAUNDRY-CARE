<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #F6F1EA; color: #2B2B2B; }
        .card-box { background-color: #FAF7F2; border: 1px solid #E5DDD3; border-radius: 14px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold m-0">Hallo, <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?>!</h2>
                    <small class="text-muted">Selamat datang di sistem LaundryCare</small>
                </div>
                <span class="badge bg-secondary px-3 py-2"><?= htmlspecialchars(strtoupper($_SESSION['role'] ?? 'ADMIN')) ?></span>
            </div>

            <!-- 4 Kartu Ringkasan -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card-box p-3">
                        <small class="text-muted d-block">Total Pelanggan</small>
                        <h3 class="fw-bold mt-1 mb-0"><?= $totalPelanggan ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-box p-3">
                        <small class="text-muted d-block">Total Pesanan</small>
                        <h3 class="fw-bold mt-1 mb-0"><?= $totalPesanan ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-box p-3">
                        <small class="text-muted d-block">Selesai</small>
                        <h3 class="fw-bold mt-1 mb-0"><?= $totalSelesai ?? 0 ?></h3>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-box p-3">
                        <small class="text-muted d-block">Pendapatan</small>
                        <h3 class="fw-bold mt-1 mb-0">Rp <?= number_format($pendapatan ?? 0, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

            <!-- Grafik & Pesanan Terbaru -->
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card-box p-4 h-100">
                        <h6 class="fw-bold mb-3">Pendapatan Mingguan</h6>
                        <canvas id="grafikPendapatan" height="140"></canvas>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card-box p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold m-0">Pesanan Terbaru</h6>
                            <a href="index.php?page=status" class="small text-decoration-none" style="color: #5C7C6B;">Lihat Semua →</a>
                        </div>
                        <?php if (!empty($pesananTerbaru)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($pesananTerbaru as $row): ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <strong><?= htmlspecialchars($row['kode_transaksi']) ?></strong>
                                            <div class="small text-muted"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                                        </div>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($row['status']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted small mb-0">Belum ada data transaksi.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('grafikPendapatan');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?= json_encode($pendapatanMingguan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
            borderColor: '#5C7C6B',
            backgroundColor: 'rgba(92, 124, 107, 0.15)',
            tension: 0.35,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: context => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(context.parsed.y)
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value)
                }
            }
        }
    }
});
</script>
</body>
</html>