<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota <?= htmlspecialchars($nota['kode_transaksi']) ?> - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F6F1EA; color: #2B2B2B; }
        .nota-box {
            max-width: 540px;
            background: #FAF7F2;
            border: 1px solid #E5DDD3;
            border-radius: 14px;
        }
        .btn-sage { background-color: #5C7C6B; color: #fff; border: none; }
        .btn-sage:hover { background-color: #4A6657; color: #fff; }
        @media print {
            body { background-color: #fff !important; }
            .no-print { display: none !important; }
            .nota-box { border: none !important; box-shadow: none !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="p-4">
    <div class="nota-box mx-auto p-4 shadow-sm">
        <div class="text-center border-bottom pb-3 mb-3">
            <h4 class="fw-bold m-0" style="color: #23372C;">LaundryCare</h4>
            <small class="text-muted">Bersih, Rapi, dan Cepat!</small>
        </div>

        <div class="d-flex justify-content-between small mb-3">
            <div>
                <div><strong>No. Nota:</strong> <?= htmlspecialchars($nota['kode_transaksi']) ?></div>
                <div><strong>Pelanggan:</strong> <?= htmlspecialchars($nota['nama_pelanggan']) ?></div>
                <div><strong>No. HP:</strong> <?= htmlspecialchars($nota['no_hp']) ?></div>
            </div>
            <div class="text-end">
                <div><strong>Tgl Masuk:</strong> <?= date('d/m/Y', strtotime($nota['tanggal_masuk'])) ?></div>
                <div><strong>Tgl Selesai:</strong> <?= date('d/m/Y', strtotime($nota['tanggal_selesai'])) ?></div>
                <div><strong>Status Bayar:</strong> <?= htmlspecialchars($nota['status_bayar'] ?? 'Belum Bayar') ?></div>
            </div>
        </div>

        <table class="table table-bordered small mb-3">
            <thead class="table-light">
                <tr>
                    <th>Layanan</th>
                    <th class="text-end">Berat</th>
                    <th class="text-end">Tarif</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($nota['nama_layanan'] ?? 'Layanan Laundry') ?></td>
                    <td class="text-end"><?= htmlspecialchars((string) ($nota['berat'] ?? 0)) ?> kg</td>
                    <td class="text-end">Rp <?= number_format((int) ($nota['harga'] ?? 0), 0, ',', '.') ?></td>
                    <td class="text-end fw-bold">Rp <?= number_format((int) ($nota['subtotal'] ?? $nota['total_harga']), 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
            <span class="fw-bold">Total Tagihan</span>
            <h5 class="fw-bold m-0">Rp <?= number_format((int) $nota['total_harga'], 0, ',', '.') ?></h5>
        </div>

        <div class="d-flex gap-2 no-print">
            <button onclick="window.print()" class="btn btn-sage w-100">Cetak Nota</button>
            <a href="index.php?page=pembayaran" class="btn btn-outline-secondary w-100">Kembali</a>
        </div>
    </div>
</body>
</html>