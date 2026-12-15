<?php
class LaporanController {
    public function index() {
        $db = (new Database())->getConnection();
        $dari   = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        $stmt = $db->prepare("
            SELECT t.*, p.nama_pelanggan, pb.status_bayar
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            LEFT JOIN pembayaran pb ON t.id_transaksi = pb.id_transaksi
            WHERE t.tanggal_masuk BETWEEN :dari AND :sampai
            ORDER BY t.tanggal_masuk ASC, t.id_transaksi ASC
        ");
        $stmt->execute([':dari' => $dari, ':sampai' => $sampai]);
        $laporan = $stmt->fetchAll();

        $totalPelanggan  = (int) $db->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
        $totalTransaksi  = count($laporan);
        $totalPendapatan = 0;
        foreach ($laporan as $item) {
            if (($item['status_bayar'] ?? '') === 'Lunas') {
                $totalPendapatan += (int) $item['total_harga'];
            }
        }

        // Jika tombol Export Excel diklik
        if (isset($_GET['export']) && $_GET['export'] === 'excel') {
            $filename = "Laporan_LaundryCare_{$dari}_sd_{$sampai}.xls";
            header("Content-Type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header("Pragma: no-cache");
            header("Expires: 0");

            echo "<table border='1'>";
            echo "<tr><th colspan='7' style='font-size:14pt;'>LAPORAN PENDAPATAN LAUNDRYCARE</th></tr>";
            echo "<tr><th colspan='7'>Periode: " . date('d/m/Y', strtotime($dari)) . " s/d " . date('d/m/Y', strtotime($sampai)) . "</th></tr>";
            echo "<tr></tr>";
            echo "<tr style='background-color:#23372C; color:#FFFFFF;'>
                    <th>No</th>
                    <th>No. Nota</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal Masuk</th>
                    <th>Total Harga</th>
                    <th>Status Cucian</th>
                    <th>Status Pembayaran</th>
                  </tr>";

            foreach ($laporan as $i => $row) {
                echo "<tr>";
                echo "<td>" . ($i + 1) . "</td>";
                echo "<td>" . htmlspecialchars($row['kode_transaksi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                echo "<td>" . date('d/m/Y', strtotime($row['tanggal_masuk'])) . "</td>";
                echo "<td>" . (int) $row['total_harga'] . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status_bayar'] ?? 'Belum Bayar') . "</td>";
                echo "</tr>";
            }

            echo "<tr>
                    <td colspan='4'><strong>Total Pendapatan (Lunas)</strong></td>
                    <td colspan='3'><strong>" . $totalPendapatan . "</strong></td>
                  </tr>";
            echo "</table>";
            exit;
        }

        require_once __DIR__ . '/../views/laporan/index.php';
    }
}