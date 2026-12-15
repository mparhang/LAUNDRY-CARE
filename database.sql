CREATE DATABASE IF NOT EXISTS db_laundrycare
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci;

USE db_laundrycare;

CREATE TABLE IF NOT EXISTS users (
	id_user INT UNSIGNED NOT NULL AUTO_INCREMENT,
	nama VARCHAR(100) NOT NULL,
	username VARCHAR(50) NOT NULL,
	password VARCHAR(255) NOT NULL,
	role ENUM('admin', 'karyawan') NOT NULL DEFAULT 'karyawan',
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id_user),
	UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
	id_pelanggan INT UNSIGNED NOT NULL AUTO_INCREMENT,
	nama_pelanggan VARCHAR(100) NOT NULL,
	no_hp VARCHAR(20) NOT NULL,
	alamat TEXT NOT NULL,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id_pelanggan),
	KEY idx_pelanggan_nama (nama_pelanggan),
	KEY idx_pelanggan_no_hp (no_hp)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS layanan (
	id_layanan INT UNSIGNED NOT NULL AUTO_INCREMENT,
	nama_layanan VARCHAR(100) NOT NULL,
	harga_per_kg DECIMAL(12, 2) NOT NULL,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id_layanan),
	UNIQUE KEY uq_layanan_nama (nama_layanan),
	CONSTRAINT chk_layanan_harga CHECK (harga_per_kg >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
	id_transaksi INT UNSIGNED NOT NULL AUTO_INCREMENT,
	kode_transaksi VARCHAR(30) NOT NULL,
	id_pelanggan INT UNSIGNED NOT NULL,
	id_user INT UNSIGNED NOT NULL,
	tanggal_masuk DATE NOT NULL,
	tanggal_selesai DATE NOT NULL,
	total_harga DECIMAL(12, 2) NOT NULL DEFAULT 0,
	status ENUM('Menunggu', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Menunggu',
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id_transaksi),
	UNIQUE KEY uq_transaksi_kode (kode_transaksi),
	KEY idx_transaksi_tanggal_masuk (tanggal_masuk),
	KEY idx_transaksi_status (status),
	CONSTRAINT fk_transaksi_pelanggan
		FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
		ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT fk_transaksi_user
		FOREIGN KEY (id_user) REFERENCES users (id_user)
		ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT chk_transaksi_total CHECK (total_harga >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_transaksi (
	id_detail INT UNSIGNED NOT NULL AUTO_INCREMENT,
	id_transaksi INT UNSIGNED NOT NULL,
	id_layanan INT UNSIGNED NOT NULL,
	berat DECIMAL(8, 2) NOT NULL,
	harga DECIMAL(12, 2) NOT NULL,
	subtotal DECIMAL(12, 2) NOT NULL,
	PRIMARY KEY (id_detail),
	KEY idx_detail_transaksi (id_transaksi),
	KEY idx_detail_layanan (id_layanan),
	CONSTRAINT fk_detail_transaksi
		FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi)
		ON UPDATE CASCADE ON DELETE CASCADE,
	CONSTRAINT fk_detail_layanan
		FOREIGN KEY (id_layanan) REFERENCES layanan (id_layanan)
		ON UPDATE CASCADE ON DELETE RESTRICT,
	CONSTRAINT chk_detail_berat CHECK (berat > 0),
	CONSTRAINT chk_detail_harga CHECK (harga >= 0),
	CONSTRAINT chk_detail_subtotal CHECK (subtotal >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pembayaran (
	id_pembayaran INT UNSIGNED NOT NULL AUTO_INCREMENT,
	id_transaksi INT UNSIGNED NOT NULL,
	jumlah_bayar DECIMAL(12, 2) NOT NULL DEFAULT 0,
	status_bayar ENUM('Belum Bayar', 'Lunas') NOT NULL DEFAULT 'Belum Bayar',
	tanggal_bayar DATE DEFAULT NULL,
	metode_bayar VARCHAR(50) DEFAULT NULL,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id_pembayaran),
	UNIQUE KEY uq_pembayaran_transaksi (id_transaksi),
	KEY idx_pembayaran_status (status_bayar),
	CONSTRAINT fk_pembayaran_transaksi
		FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi)
		ON UPDATE CASCADE ON DELETE CASCADE,
	CONSTRAINT chk_pembayaran_jumlah CHECK (jumlah_bayar >= 0)
) ENGINE=InnoDB;

INSERT IGNORE INTO users (nama, username, password, role)
VALUES
	('Administrator', 'admin', '$2y$10$y1flNqvTf1ZGQuapu8Zp0O7L3bgOI3Ch6xxQP.VgqBn4YLBY72dEW', 'admin'),
	('Karyawan', 'karyawan', '$2y$10$T4j8OFkUIJj7pt5AhyyFxOmZamN9HP7YAoEHM.Jhlm49jssufCm8a', 'karyawan');

INSERT IGNORE INTO layanan (nama_layanan, harga_per_kg)
VALUES
	('Cuci Kering', 7000),
	('Cuci Setrika', 10000),
	('Setrika', 5000);
