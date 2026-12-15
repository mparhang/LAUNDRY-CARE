<?php
class DashboardController {
    public function index() {
        $db = (new Database())->getConnection();

        $totalPelanggan = (int) $db->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
        $totalPesanan   = (int) $db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
        $totalSelesai   = (int) $db->query("SELECT COUNT(*) FROM transaksi WHERE status = 'Selesai'")->fetchColumn();
        $pendapatan     = (int) $db->query("SELECT COALESCE(SUM(jumlah_bayar), 0) FROM pembayaran WHERE status_bayar = 'Lunas'")->fetchColumn();

        $stmtPendapatanMingguan = $db->query("
            SELECT WEEKDAY(tanggal_bayar) AS hari, SUM(jumlah_bayar) AS total
            FROM pembayaran
            WHERE status_bayar = 'Lunas'
              AND tanggal_bayar >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
              AND tanggal_bayar < DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
            GROUP BY WEEKDAY(tanggal_bayar)
        ");
        $pendapatanMingguan = array_fill(0, 7, 0);
        foreach ($stmtPendapatanMingguan->fetchAll() as $row) {
            $pendapatanMingguan[(int) $row['hari']] = (float) $row['total'];
        }

        $stmt = $db->query("
            SELECT t.kode_transaksi, p.nama_pelanggan, t.status
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            ORDER BY t.id_transaksi DESC
            LIMIT 5
        ");
        $pesananTerbaru = $stmt->fetchAll();

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}