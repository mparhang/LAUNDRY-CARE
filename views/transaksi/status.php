<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Laundry - LaundryCare</title>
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
            <h3 class="fw-bold mb-4">Status Laundry</h3>
            <div class="card-box p-4">
                <table class="table align-middle mb-0">
                    <thead><tr><th>No</th><th>No. Nota</th><th>Nama Pelanggan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($transaksi as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['kode_transaksi']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        <option value="Menunggu" <?= $row['status']==='Menunggu'?'selected':'' ?>>Menunggu</option>
                                        <option value="Diproses" <?= $row['status']==='Diproses'?'selected':'' ?>>Diproses</option>
                                        <option value="Selesai" <?= $row['status']==='Selesai'?'selected':'' ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-sage">Update</button>
                                </form>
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