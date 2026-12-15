<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$role = $_SESSION['role'] ?? 'karyawan';
?>
<div class="col-md-3 col-lg-2 p-3 d-flex flex-column justify-content-between text-white no-print" style="background-color: #23372C; min-height: 100vh;">
    <div>
        <div class="text-center py-3 mb-3 border-bottom border-secondary">
            <h4 class="fw-bold m-0">LaundryCare</h4>
            <small class="text-light opacity-75">Bersih, Rapi, dan Cepat!</small>
        </div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'dashboard' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'dashboard' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=dashboard">🏠 Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'pelanggan' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'pelanggan' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=pelanggan">👥 Data Pelanggan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'transaksi' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'transaksi' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=transaksi">🧾 Transaksi Laundry</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'status' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'status' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=status">🔄 Status Laundry</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'pembayaran' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'pembayaran' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=pembayaran">💳 Pembayaran</a>
            </li>
            <?php if ($role === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link text-white rounded-3 <?= $currentPage === 'laporan' ? 'fw-semibold' : 'opacity-75' ?>"
                   style="<?= $currentPage === 'laporan' ? 'background-color: #5C7C6B;' : '' ?>"
                   href="index.php?page=laporan">📊 Laporan</a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
    <div class="pt-3 border-top border-secondary">
        <button type="button"
                class="btn btn-outline-light btn-sm w-100 mt-2"
                data-bs-toggle="modal"
                data-bs-target="#modalLogout">
            Logout
        </button>
    </div>
</div>

<!-- Pop-up Konfirmasi Logout -->
<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 390px;">
        <div class="modal-content border-0 shadow-lg"
             style="background-color: #FAF7F2; color: #2B2B2B; border-radius: 18px;">
            <div class="modal-body text-center p-4">
                <!-- Ikon badge lembut -->
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width: 56px; height: 56px; border-radius: 50%; background-color: #E7EFEA; color: #23372C; font-size: 22px; font-weight: 700;">
                    &#8594;|
                </div>

                <h5 class="fw-bold mb-1" id="modalLogoutLabel" style="color: #23372C;">
                    Konfirmasi Keluar
                </h5>
                <p class="text-muted small mb-4">
                    Apakah kamu yakin ingin keluar dari sesi <strong>LaundryCare</strong>? Pastikan pekerjaanmu sudah tersimpan.
                </p>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="button"
                            class="btn btn-outline-secondary px-4 py-2"
                            style="border-radius: 10px;"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <a href="index.php?page=logout"
                       class="btn px-4 py-2 text-white fw-semibold"
                       style="background-color: #5C7C6B; border-radius: 10px;">
                        Ya, Keluar
                    </a>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        </div>
    </div>
</div>