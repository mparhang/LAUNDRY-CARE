<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Laundry - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #F6F1EA; }
        .card-box { background-color: #FAF7F2; border: 1px solid #E5DDD3; border-radius: 14px; }
        .btn-sage { background-color: #5C7C6B; color: #fff; border: none; }
        .date-picker-trigger { position: relative; }
        .date-picker-overlay { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .date-picker-trigger:focus-within { outline: 2px solid #86b7fe; outline-offset: 2px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="fw-bold mb-4">Transaksi Laundry</h3>
            <div class="card-box p-4">
                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan</label>
                        <select name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($pelanggan as $p): ?>
                                <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama_pelanggan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga per kg</label>
                        <input type="text" id="hargaDisplay" class="form-control" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Layanan</label>
                        <select name="id_layanan" id="layananSelect" class="form-select" required onchange="hitungTotal()">
                            <option value="" data-harga="0">-- Pilih Layanan --</option>
                            <?php foreach ($layanan as $l): ?>
                                <option value="<?= $l['id_layanan'] ?>" data-harga="<?= $l['harga_per_kg'] ?>">
                                    <?= htmlspecialchars($l['nama_layanan']) ?> (Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?>/kg)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total Harga</label>
                        <input type="text" id="totalDisplay" class="form-control fw-bold" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" step="0.1" name="berat" id="beratInput" class="form-control" placeholder="0" required oninput="hitungTotal()">
                    </div>
                    <div class="col-md-4">
                        <label for="tanggalMasukDisplay" class="form-label">Tanggal Masuk</label>
                        <div class="input-group">
                            <input type="text" id="tanggalMasukDisplay" data-date-display="tanggal_masuk" class="form-control" value="<?= date('d/m/Y') ?>" placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="off" required>
                            <label class="btn btn-outline-secondary date-picker-trigger" title="Pilih tanggal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                    <path d="M3 6h2v2H3zm4 0h2v2H7zm4 0h2v2h-2zM3 10h2v2H3zm4 0h2v2H7zm4 0h2v2h-2z"/>
                                </svg>
                                <input type="date" class="date-picker-overlay" data-date-picker="tanggal_masuk" value="<?= date('Y-m-d') ?>" aria-label="Pilih tanggal masuk">
                            </label>
                        </div>
                        <input type="hidden" data-date-value="tanggal_masuk" name="tanggal_masuk" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="tanggalSelesaiDisplay" class="form-label">Tanggal Selesai</label>
                        <div class="input-group">
                            <input type="text" id="tanggalSelesaiDisplay" data-date-display="tanggal_selesai" class="form-control" value="<?= date('d/m/Y', strtotime('+2 days')) ?>" placeholder="dd/mm/yyyy" inputmode="numeric" autocomplete="off" required>
                            <label class="btn btn-outline-secondary date-picker-trigger" title="Pilih tanggal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                    <path d="M3 6h2v2H3zm4 0h2v2H7zm4 0h2v2h-2zM3 10h2v2H3zm4 0h2v2H7zm4 0h2v2h-2z"/>
                                </svg>
                                <input type="date" class="date-picker-overlay" data-date-picker="tanggal_selesai" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" aria-label="Pilih tanggal selesai">
                            </label>
                        </div>
                        <input type="hidden" data-date-value="tanggal_selesai" name="tanggal_selesai" value="<?= date('Y-m-d', strtotime('+2 days')) ?>">
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-sage px-4 py-2">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function hitungTotal() {
    const sel   = document.getElementById('layananSelect');
    const harga = parseFloat(sel.options[sel.selectedIndex]?.dataset.harga || 0);
    const berat = parseFloat(document.getElementById('beratInput').value || 0);
    document.getElementById('hargaDisplay').value = 'Rp ' + harga.toLocaleString('id-ID');
    document.getElementById('totalDisplay').value = 'Rp ' + Math.round(harga * berat).toLocaleString('id-ID');
}
</script>
<script src="public/js/date-input.js"></script>
</body>
</html>