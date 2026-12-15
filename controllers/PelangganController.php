<?php
class PelangganController {
    public function index() {
        $db = (new Database())->getConnection();

        // 1. Tambah pelanggan
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
            $stmt = $db->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES (:nama, :hp, :alamat)");
            $stmt->execute([
                ':nama'   => trim($_POST['nama_pelanggan']),
                ':hp'     => trim($_POST['no_hp']),
                ':alamat' => trim($_POST['alamat'])
            ]);
            header("Location: index.php?page=pelanggan");
            exit;
        }

        // 2. Update / Edit pelanggan
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            $stmt = $db->prepare("UPDATE pelanggan SET nama_pelanggan = :nama, no_hp = :hp, alamat = :alamat WHERE id_pelanggan = :id");
            $stmt->execute([
                ':nama'   => trim($_POST['nama_pelanggan']),
                ':hp'     => trim($_POST['no_hp']),
                ':alamat' => trim($_POST['alamat']),
                ':id'     => (int) $_POST['id_pelanggan']
            ]);
            header("Location: index.php?page=pelanggan");
            exit;
        }

        // 3. Hapus pelanggan
        if (isset($_GET['hapus'])) {
            $idPelanggan = (int) $_GET['hapus'];
            $pesan = [
                'type' => 'success',
                'text' => 'Data pelanggan berhasil dihapus.'
            ];

            if ($idPelanggan <= 0) {
                $pesan = [
                    'type' => 'danger',
                    'text' => 'ID pelanggan tidak valid.'
                ];
            } else {
                $stmt = $db->prepare("SELECT 1 FROM transaksi WHERE id_pelanggan = :id LIMIT 1");
                $stmt->execute([':id' => $idPelanggan]);

                if ($stmt->fetchColumn()) {
                    $pesan = [
                        'type' => 'warning',
                        'text' => 'Pelanggan tidak dapat dihapus karena masih memiliki transaksi.'
                    ];
                } else {
                    try {
                        $stmt = $db->prepare("DELETE FROM pelanggan WHERE id_pelanggan = :id");
                        $stmt->execute([':id' => $idPelanggan]);

                        if ($stmt->rowCount() === 0) {
                            $pesan = [
                                'type' => 'warning',
                                'text' => 'Data pelanggan tidak ditemukan.'
                            ];
                        }
                    } catch (PDOException $e) {
                        if ($e->getCode() !== '23000') {
                            throw $e;
                        }

                        $pesan = [
                            'type' => 'warning',
                            'text' => 'Pelanggan tidak dapat dihapus karena masih memiliki data terkait.'
                        ];
                    }
                }
            }

            $_SESSION['pesan_pelanggan'] = $pesan;
            header("Location: index.php?page=pelanggan");
            exit;
        }

        // 4. Pencarian / filter data pelanggan
        $cari = trim($_GET['cari'] ?? '');
        if ($cari !== '') {
            $stmt = $db->prepare("
                SELECT * FROM pelanggan
                WHERE nama_pelanggan LIKE :cari OR no_hp LIKE :cari OR alamat LIKE :cari
                ORDER BY id_pelanggan DESC
            ");
            $stmt->execute([':cari' => '%' . $cari . '%']);
            $pelanggan = $stmt->fetchAll();
        } else {
            $pelanggan = $db->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC")->fetchAll();
        }

        require_once __DIR__ . '/../views/pelanggan/index.php';
    }
}