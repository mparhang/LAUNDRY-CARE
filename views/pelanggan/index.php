<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F6F1EA; color: #2B2B2B; }
        .card-box { background-color: #FAF7F2; border: 1px solid #E5DDD3; border-radius: 14px; }
        .btn-sage { background-color: #5C7C6B; color: #fff; border: none; }
        .btn-sage:hover { background-color: #4A6657; color: #fff; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="fw-bold mb-4">Data Pelanggan</h3>

            <?php if (!empty($_SESSION['pesan_pelanggan'])): ?>
                <?php $pesanPelanggan = $_SESSION['pesan_pelanggan']; unset($_SESSION['pesan_pelanggan']); ?>
                <div class="alert alert-<?= htmlspecialchars($pesanPelanggan['type']) ?>" role="alert">
                    <?= htmlspecialchars($pesanPelanggan['text']) ?>
                </div>
            <?php endif; ?>

            <!-- Form Tambah Pelanggan -->
            <div class="card-box p-4 mb-4">
                <h6 class="fw-bold mb-3">+ Tambah Pelanggan</h6>
                <form method="POST" class="row g-2">
                    <div class="col-md-4"><input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan" required></div>
                    <div class="col-md-3"><input type="text" name="no_hp" class="form-control" placeholder="No. HP" required></div>
                    <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
                    <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-sage w-100">Simpan</button></div>
                </form>
            </div>

            <!-- Form Pencarian + Tabel Pelanggan -->
            <div class="card-box p-4">
                <form method="GET" class="row g-2 mb-3">
                    <input type="hidden" name="page" value="pelanggan">
                    <div class="col-md-6">
                        <input type="text" name="cari" value="<?= htmlspecialchars($cari ?? '') ?>" class="form-control" placeholder="Cari nama pelanggan, no. HP, atau alamat...">
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-sage">Cari</button>
                    </div>
                    <?php if (!empty($cari)): ?>
                    <div class="col-md-auto">
                        <a href="index.php?page=pelanggan" class="btn btn-outline-secondary">Reset</a>
                    </div>
                    <?php endif; ?>
                </form>

                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pelanggan)): ?>
                            <?php foreach ($pelanggan as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit"
                                            data-id="<?= (int) $row['id_pelanggan'] ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_pelanggan'], ENT_QUOTES) ?>"
                                            data-hp="<?= htmlspecialchars($row['no_hp'], ENT_QUOTES) ?>"
                                            data-alamat="<?= htmlspecialchars($row['alamat'], ENT_QUOTES) ?>"
                                            onclick="isiFormEdit(this)">
                                            Edit
                                        </button>
                                        <a href="index.php?page=pelanggan&hapus=<?= (int) $row['id_pelanggan'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus pelanggan ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Data pelanggan tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" style="background-color: #FAF7F2;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Data Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_pelanggan" id="edit_id">
                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" id="edit_hp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" id="edit_alamat" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-sage">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function isiFormEdit(btn) {
    document.getElementById('edit_id').value     = btn.dataset.id;
    document.getElementById('edit_nama').value   = btn.dataset.nama;
    document.getElementById('edit_hp').value     = btn.dataset.hp;
    document.getElementById('edit_alamat').value = btn.dataset.alamat;
}
</script>
</body>
</html>