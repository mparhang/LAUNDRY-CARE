<?php
class PelangganModel {
	private $conn;

	public function __construct($db) {
		$this->conn = $db;
	}

	public function create($namaPelanggan, $noHp, $alamat) {
		$stmt = $this->conn->prepare("INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat)
			VALUES (:nama, :no_hp, :alamat)");
		return $stmt->execute([
			':nama' => trim($namaPelanggan),
			':no_hp' => trim($noHp),
			':alamat' => trim($alamat)
		]);
	}

	public function update($idPelanggan, $namaPelanggan, $noHp, $alamat) {
		$stmt = $this->conn->prepare("UPDATE pelanggan
			SET nama_pelanggan = :nama, no_hp = :no_hp, alamat = :alamat
			WHERE id_pelanggan = :id");
		return $stmt->execute([
			':nama' => trim($namaPelanggan),
			':no_hp' => trim($noHp),
			':alamat' => trim($alamat),
			':id' => (int) $idPelanggan
		]);
	}

	public function delete($idPelanggan) {
		$stmt = $this->conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan = :id");
		return $stmt->execute([':id' => (int) $idPelanggan]);
	}

	public function getAll() {
		$stmt = $this->conn->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
		return $stmt->fetchAll();
	}

	public function search($keyword) {
		$keyword = '%' . trim($keyword) . '%';
		$stmt = $this->conn->prepare("SELECT * FROM pelanggan
			WHERE nama_pelanggan LIKE :nama
				OR no_hp LIKE :no_hp
				OR alamat LIKE :alamat
			ORDER BY id_pelanggan DESC");
		$stmt->execute([
			':nama' => $keyword,
			':no_hp' => $keyword,
			':alamat' => $keyword
		]);
		return $stmt->fetchAll();
	}

	public function findById($idPelanggan) {
		$stmt = $this->conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = :id LIMIT 1");
		$stmt->execute([':id' => (int) $idPelanggan]);
		return $stmt->fetch();
	}
}
