<?php
class TransaksiController {
    public function create() {
        require_once __DIR__ . '/../config/WhatsApp.php';
        $db = (new Database())->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idPelanggan = (int) $_POST['id_pelanggan'];
            $idLayanan   = (int) $_POST['id_layanan'];
            $berat       = (float) $_POST['berat'];
            $tglMasuk    = $_POST['tanggal_masuk'];
            $tglSelesai  = $_POST['tanggal_selesai'];

            $stmtLayanan = $db->prepare("SELECT harga_per_kg FROM layanan WHERE id_layanan = :id");
            $stmtLayanan->execute([':id' => $idLayanan]);
            $harga = (int) $stmtLayanan->fetchColumn();
            $total = (int) round($berat * $harga);
            $kode  = 'PJ-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

            $stmt = $db->prepare("INSERT INTO transaksi (kode_transaksi, id_pelanggan, id_user, tanggal_masuk, tanggal_selesai, total_harga, status) VALUES (:kode, :pel, :usr, :masuk, :selesai, :total, 'Menunggu')");
            $stmt->execute([
                ':kode'    => $kode,
                ':pel'     => $idPelanggan,
                ':usr'     => $_SESSION['user_id'],
                ':masuk'   => $tglMasuk,
                ':selesai' => $tglSelesai,
                ':total'   => $total
            ]);
            $idTransaksi = $db->lastInsertId();

            $stmtDetail = $db->prepare("INSERT INTO detail_transaksi (id_transaksi, id_layanan, berat, harga, subtotal) VALUES (:trx, :lay, :berat, :harga, :sub)");
            $stmtDetail->execute([
                ':trx'   => $idTransaksi,
                ':lay'   => $idLayanan,
                ':berat' => $berat,
                ':harga' => $harga,
                ':sub'   => $total
            ]);

            $stmtBayar = $db->prepare("INSERT INTO pembayaran (id_transaksi, jumlah_bayar, status_bayar) VALUES (:trx, :jml, 'Belum Bayar')");
            $stmtBayar->execute([':trx' => $idTransaksi, ':jml' => $total]);

            $stmtInfo = $db->prepare("SELECT p.nama_pelanggan, p.no_hp, l.nama_layanan
                FROM pelanggan p
                JOIN layanan l ON l.id_layanan = :id_layanan
                WHERE p.id_pelanggan = :id_pelanggan
                LIMIT 1");
            $stmtInfo->execute([
                ':id_layanan' => $idLayanan,
                ':id_pelanggan' => $idPelanggan
            ]);
            $info = $stmtInfo->fetch();

            if ($info && !empty($info['no_hp'])) {
                $pesanNota = "*NOTA LAUNDRY - LAUNDRY CARE*\n"
                    . "Halo *" . $info['nama_pelanggan'] . "*,\n"
                    . "Pesanan laundry kamu sudah kami terima:\n\n"
                    . " No. Nota: *" . $kode . "*\n"
                    . " Layanan: " . $info['nama_layanan'] . "\n"
                    . " Berat: " . $berat . " kg\n"
                    . " Tgl Masuk: " . date('d/m/Y', strtotime($tglMasuk)) . "\n"
                    . " Estimasi Selesai: " . date('d/m/Y', strtotime($tglSelesai)) . "\n"
                    . " Total Tagihan: *Rp " . number_format($total, 0, ',', '.') . "*\n"
                    . " Status Cucian: *Menunggu*\n\n"
                    . "Terima kasih telah mempercayakan cucianmu kepada kami.";

                WhatsApp::kirimPesan($info['no_hp'], $pesanNota);
            }

            header("Location: index.php?page=status");
            exit;
        }

        $pelanggan = $db->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC")->fetchAll();
        $layanan   = $db->query("SELECT * FROM layanan ORDER BY nama_layanan ASC")->fetchAll();
        require_once __DIR__ . '/../views/transaksi/index.php';
    }

    public function status() {
        require_once __DIR__ . '/../config/WhatsApp.php';
        $db = (new Database())->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_transaksi'], $_POST['status'])) {
            $idTransaksi = (int) $_POST['id_transaksi'];
            $statusBaru = $_POST['status'];
            $statusValid = ['Menunggu', 'Diproses', 'Selesai'];

            if (in_array($statusBaru, $statusValid, true)) {
                $stmt = $db->prepare("UPDATE transaksi SET status = :status WHERE id_transaksi = :id");
                $stmt->execute([':status' => $statusBaru, ':id' => $idTransaksi]);

                if ($stmt->rowCount() > 0) {
                    $stmtTrx = $db->prepare("SELECT t.kode_transaksi, t.tanggal_selesai, t.total_harga,
                            p.nama_pelanggan, p.no_hp
                        FROM transaksi t
                        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
                        WHERE t.id_transaksi = :id
                        LIMIT 1");
                    $stmtTrx->execute([':id' => $idTransaksi]);
                    $trx = $stmtTrx->fetch();

                    if ($trx && !empty($trx['no_hp'])) {
                        if ($statusBaru === 'Selesai') {
                            $pesan = "*PENGINGAT AMBIL LAUNDRY - LAUNDRY CARE*\n"
                                . "Halo *" . $trx['nama_pelanggan'] . "*,\n"
                                . "Cucian dengan nota *" . $trx['kode_transaksi'] . "* sudah *SELESAI* dan siap diambil.\n"
                                . " Total Tagihan: *Rp " . number_format((float) $trx['total_harga'], 0, ',', '.') . "*\n\n"
                                . "Silakan datang ke outlet untuk pengambilan. Terima kasih!";
                        } else {
                            $pesan = "*UPDATE STATUS LAUNDRY - LAUNDRY CARE*\n"
                                . "Halo *" . $trx['nama_pelanggan'] . "*,\n"
                                . "Status cucian dengan nota *" . $trx['kode_transaksi'] . "* saat ini: *" . $statusBaru . "*.\n"
                                . " Estimasi Selesai: " . date('d/m/Y', strtotime($trx['tanggal_selesai']));
                        }

                        WhatsApp::kirimPesan($trx['no_hp'], $pesan);
                    }
                }
            }

            header("Location: index.php?page=status");
            exit;
        }

        $transaksi = $db->query("
            SELECT t.*, p.nama_pelanggan
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            ORDER BY t.id_transaksi DESC
        ")->fetchAll();
        require_once __DIR__ . '/../views/transaksi/status.php';
    }

    public function pembayaran() {
        $db = (new Database())->getConnection();

        if (isset($_GET['lunas'])) {
            $stmt = $db->prepare("UPDATE pembayaran SET status_bayar = 'Lunas', tanggal_bayar = CURDATE() WHERE id_pembayaran = :id");
            $stmt->execute([':id' => (int) $_GET['lunas']]);
            header("Location: index.php?page=pembayaran");
            exit;
        }

        $pembayaran = $db->query("
            SELECT pb.*, t.kode_transaksi, t.total_harga, p.nama_pelanggan
            FROM pembayaran pb
            JOIN transaksi t ON pb.id_transaksi = t.id_transaksi
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            ORDER BY pb.id_pembayaran DESC
        ")->fetchAll();
        require_once __DIR__ . '/../views/transaksi/pembayaran.php';
    }

    public function nota() {
        $db = (new Database())->getConnection();
        $idTransaksi = (int) ($_GET['id'] ?? 0);

        $stmt = $db->prepare("
            SELECT t.*, p.nama_pelanggan, p.no_hp, p.alamat,
                   dt.berat, dt.harga, dt.subtotal,
                   l.nama_layanan,
                   pb.status_bayar, pb.tanggal_bayar, pb.metode_bayar
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            LEFT JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
            LEFT JOIN layanan l ON dt.id_layanan = l.id_layanan
            LEFT JOIN pembayaran pb ON t.id_transaksi = pb.id_transaksi
            WHERE t.id_transaksi = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $idTransaksi]);
        $nota = $stmt->fetch();

        if (!$nota) {
            header("Location: index.php?page=pembayaran");
            exit;
        }

        require_once __DIR__ . '/../views/transaksi/nota.php';
    }
}