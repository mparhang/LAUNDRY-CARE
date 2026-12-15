<?php
class TransaksiModel {
	private $conn;

	public function __construct($db) {
		$this->conn = $db;
	}

	public function getPelanggan() {
		return $this->conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC")->fetchAll();
	}

	public function getLayanan() {
		return $this->conn->query("SELECT * FROM layanan ORDER BY nama_layanan ASC")->fetchAll();
	}

	public function create($idPelanggan, $idLayanan, $berat, $tanggalMasuk, $tanggalSelesai, $idUser) {
		if ((int) $idPelanggan < 1 || (int) $idLayanan < 1 || (int) $idUser < 1 || (float) $berat <= 0) {
			throw new InvalidArgumentException('Data transaksi tidak valid.');
		}

		$this->conn->beginTransaction();

		try {
			$stmtLayanan = $this->conn->prepare("SELECT harga_per_kg FROM layanan WHERE id_layanan = :id");
			$stmtLayanan->execute([':id' => (int) $idLayanan]);
			$harga = $stmtLayanan->fetchColumn();

			if ($harga === false) {
				throw new RuntimeException('Layanan tidak ditemukan.');
			}

			$harga = (float) $harga;
			$berat = (float) $berat;
			$total = round($berat * $harga, 2);
			$kode = 'PJ-' . date('ymdHis') . strtoupper(bin2hex(random_bytes(3)));

			$stmtTransaksi = $this->conn->prepare("INSERT INTO transaksi
				(kode_transaksi, id_pelanggan, id_user, tanggal_masuk, tanggal_selesai, total_harga, status)
				VALUES (:kode, :pelanggan, :user, :masuk, :selesai, :total, 'Menunggu')");
			$stmtTransaksi->execute([
				':kode' => $kode,
				':pelanggan' => (int) $idPelanggan,
				':user' => (int) $idUser,
				':masuk' => $tanggalMasuk,
				':selesai' => $tanggalSelesai,
				':total' => $total
			]);
			$idTransaksi = $this->conn->lastInsertId();

			$stmtDetail = $this->conn->prepare("INSERT INTO detail_transaksi
				(id_transaksi, id_layanan, berat, harga, subtotal)
				VALUES (:transaksi, :layanan, :berat, :harga, :subtotal)");
			$stmtDetail->execute([
				':transaksi' => $idTransaksi,
				':layanan' => (int) $idLayanan,
				':berat' => $berat,
				':harga' => $harga,
				':subtotal' => $total
			]);

			$stmtPembayaran = $this->conn->prepare("INSERT INTO pembayaran
				(id_transaksi, jumlah_bayar, status_bayar)
				VALUES (:transaksi, :jumlah, 'Belum Bayar')");
			$stmtPembayaran->execute([
				':transaksi' => $idTransaksi,
				':jumlah' => $total
			]);

			$this->conn->commit();
			return $idTransaksi;
		} catch (Throwable $e) {
			if ($this->conn->inTransaction()) {
				$this->conn->rollBack();
			}
			throw $e;
		}
	}

	public function getAll() {
		$stmt = $this->conn->query("SELECT t.*, p.nama_pelanggan
			FROM transaksi t
			JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
			ORDER BY t.id_transaksi DESC");
		return $stmt->fetchAll();
	}

	public function updateStatus($idTransaksi, $status) {
		$statusValid = ['Menunggu', 'Diproses', 'Selesai'];
		if (!in_array($status, $statusValid, true)) {
			throw new InvalidArgumentException('Status transaksi tidak valid.');
		}

		$stmt = $this->conn->prepare("UPDATE transaksi SET status = :status WHERE id_transaksi = :id");
		return $stmt->execute([
			':status' => $status,
			':id' => (int) $idTransaksi
		]);
	}

	public function getPembayaran() {
		$stmt = $this->conn->query("SELECT pb.*, t.kode_transaksi, t.total_harga, p.nama_pelanggan
			FROM pembayaran pb
			JOIN transaksi t ON pb.id_transaksi = t.id_transaksi
			JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
			ORDER BY pb.id_pembayaran DESC");
		return $stmt->fetchAll();
	}

	public function markPaid($idPembayaran) {
		$stmt = $this->conn->prepare("UPDATE pembayaran
			SET status_bayar = 'Lunas', tanggal_bayar = CURDATE()
			WHERE id_pembayaran = :id");
		return $stmt->execute([':id' => (int) $idPembayaran]);
	}

	public function getNotaById($idTransaksi) {
		$stmt = $this->conn->prepare("SELECT t.*, p.nama_pelanggan, p.no_hp, p.alamat,
				dt.berat, dt.harga, dt.subtotal, l.nama_layanan,
				pb.status_bayar, pb.tanggal_bayar, pb.metode_bayar
			FROM transaksi t
			JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
			LEFT JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
			LEFT JOIN layanan l ON dt.id_layanan = l.id_layanan
			LEFT JOIN pembayaran pb ON t.id_transaksi = pb.id_transaksi
			WHERE t.id_transaksi = :id
			LIMIT 1");
		$stmt->execute([':id' => (int) $idTransaksi]);
		return $stmt->fetch();
	}
}
