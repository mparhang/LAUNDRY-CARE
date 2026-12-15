<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F6F1EA; }
        .card-box { background-color: #FAF7F2; border: 1px solid #E5DDD3; border-radius: 14px; }
        .btn-sage { background-color: #5C7C6B; color: #fff; border: none; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="fw-bold mb-4">Pembayaran</h3>
            <div class="card-box p-4">
                <table class="table align-middle mb-0">
                    <thead><tr><th>No</th><th>No. Nota</th><th>Nama Pelanggan</th><th>Total Tagihan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($pembayaran as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['kode_transaksi']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $row['status_bayar']==='Lunas'?'bg-success':'bg-warning text-dark' ?>">
                                    <?= htmlspecialchars($row['status_bayar']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status_bayar'] !== 'Lunas'): ?>
                                    <a href="index.php?page=pembayaran&lunas=<?= $row['id_pembayaran'] ?>" class="btn btn-sm btn-sage">Bayar</a>
                                <?php else: ?>
                                    <a href="index.php?page=nota&id=<?= (int) $row['id_transaksi'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Cetak</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>