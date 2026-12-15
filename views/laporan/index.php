<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Owner - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F6F1EA; color: #2B2B2B; }
        .card-box { background-color: #FAF7F2; border: 1px solid #E5DDD3; border-radius: 14px; }
        .btn-sage { background-color: #5C7C6B; color: #fff; border: none; }
        .btn-sage:hover { background-color: #4A6657; color: #fff; }
        .date-picker-trigger { position: relative; }
        .date-picker-overlay { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .date-picker-trigger:focus-within { outline: 2px solid #86b7fe; outline-offset: 2px; }
        .print-header { display: none; }

        @media print {
            body { background-color: #FFFFFF !important; color: #000000 !important; }
            .no-print { display: none !important; }
            .print-header { display: block !important; }
            .main-content { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; padding: 0 !important; }
            .card-box { background-color: #FFFFFF !important; border: 1px solid #CCCCCC !important; box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse !important; font-size: 11pt; }
            th, td { border: 1px solid #999999 !important; padding: 6px 8px !important; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4 main-content">
            <!-- Kop Resmi Khusus Saat Cetak / Save as PDF -->
            <div class="print-header text-center border-bottom pb-3 mb-4">
                <h3 class="fw-bold m-0">LAPORAN PENDAPATAN LAUNDRYCARE</h3>
                <p class="m-0">Periode: <?= date('d/m/Y', strtotime($dari)) ?> s/d <?= date('d/m/Y', strtotime($sampai)) ?></p>
                <small class="text-muted">Dicetak pada: <?= date('d/m/Y H:i') ?></small>
            </div>

            <!-- Baris Judul & Tombol Export (Disembunyikan saat print) -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
                <div>
                    <h3 class="fw-bold m-0">Laporan Keuangan & Transaksi</h3>
                    <small class="text-muted">Khusus Admin / Owner</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php?page=laporan&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>&export=excel"
                       class="btn btn-success">
                        Export Excel (.xls)
                    </a>
                    <button onclick="window.print()" class="btn btn-sage">
                        Cetak / Simpan PDF
                    </button>
                </div>
            </div>

            <!-- Form Filter Periode (Disembunyikan saat print) -->
            <form method="GET" class="card-box p-3 mb-4 row g-2 align-items-end no-print">
                <input type="hidden" name="page" value="laporan">
                <div class="col-md-4">
                    <label for="dariTanggalDisplay" class="small fw-semibold">Dari Tanggal</label>
                    <div class="input-group">
                        <input type="text" id="dariTanggalDisplay" data-date-display="dari" value="<?= date('d/m/Y', strtotime($dari)) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="off" class="form-control" required>
                        <label class="btn btn-outline-secondary date-picker-trigger" title="Pilih tanggal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                <path d="M3 6h2v2H3zm4 0h2v2H7zm4 0h2v2h-2zM3 10h2v2H3zm4 0h2v2H7zm4 0h2v2h-2z"/>
                            </svg>
                            <input type="date" class="date-picker-overlay" data-date-picker="dari" value="<?= htmlspecialchars($dari) ?>" aria-label="Pilih tanggal awal periode">
                        </label>
                    </div>
                    <input type="hidden" data-date-value="dari" name="dari" value="<?= htmlspecialchars($dari) ?>">
                </div>
                <div class="col-md-4">
                    <label for="sampaiTanggalDisplay" class="small fw-semibold">Sampai Tanggal</label>
                    <div class="input-group">
                        <input type="text" id="sampaiTanggalDisplay" data-date-display="sampai" value="<?= date('d/m/Y', strtotime($sampai)) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="off" class="form-control" required>
                        <label class="btn btn-outline-secondary date-picker-trigger" title="Pilih tanggal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                <path d="M3 6h2v2H3zm4 0h2v2H7zm4 0h2v2h-2zM3 10h2v2H3zm4 0h2v2H7zm4 0h2v2h-2z"/>
                            </svg>
                            <input type="date" class="date-picker-overlay" data-date-picker="sampai" value="<?= htmlspecialchars($sampai) ?>" aria-label="Pilih tanggal akhir periode">
                        </label>
                    </div>
                    <input type="hidden" data-date-value="sampai" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-sage w-100">Tampilkan Periode</button>
                </div>
            </form>

            <!-- Ringkasan Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-4">
                    <div class="card-box p-3">
                        <small class="text-muted">Pendapatan (Lunas)</small>
                        <h4 class="fw-bold mb-0">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-box p-3">
                        <small class="text-muted">Total Transaksi</small>
                        <h4 class="fw-bold mb-0"><?= $totalTransaksi ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-box p-3">
                        <small class="text-muted">Total Pelanggan</small>
                        <h4 class="fw-bold mb-0"><?= $totalPelanggan ?></h4>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Laporan -->
            <div class="card-box p-4">
                <table class="table table-bordered table-hover align-middle mb-0" id="tabelLaporan">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Nota</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Masuk</th>
                            <th class="text-end">Total Harga</th>
                            <th>Status Cucian</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($laporan)): ?>
                            <?php foreach ($laporan as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['kode_transaksi']) ?></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
                                <td class="text-end">Rp <?= number_format((int) $row['total_harga'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td><?= htmlspecialchars($row['status_bayar'] ?? 'Belum Bayar') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="public/js/date-input.js"></script>
</body>
</html>