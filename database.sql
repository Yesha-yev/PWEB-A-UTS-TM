-- Gunakan database
USE umkm_banyuwangi;

-- Hapus tabel lama jika sudah ada
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS umkm;

-- Buat tabel UMKM
CREATE TABLE umkm (
    id_umkm INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_umkm VARCHAR(100) NOT NULL,
    pemilik VARCHAR(100) NOT NULL,
    alamat TEXT,
    kategori VARCHAR(50),
    kontak VARCHAR(20),
    tanggal_daftar DATE
);

-- Buat tabel PRODUK
CREATE TABLE produk (
    id_produk INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_umkm INT(11) NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(15,2),
    stok INT,
    deskripsi TEXT,
    FOREIGN KEY (id_umkm) REFERENCES umkm(id_umkm)
);

-- Buat tabel TRANSAKSI
CREATE TABLE transaksi (
    id_transaksi INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_produk INT(11) NOT NULL,
    jumlah INT,
    total DECIMAL(15,2),
    tanggal_transaksi DATE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

-- Isi tabel UMKM
INSERT INTO umkm (nama_umkm, pemilik, alamat, kategori, kontak, tanggal_daftar) VALUES
('Kopi Lerek Ijen','Siti Aminah','Licin, Banyuwangi','Kuliner','08123456789','2024-06-20'),
('Batik Gajah Oling','Budi Santoso','Glenmore, Banyuwangi','Kerajinan','08129876543','2024-07-01');

-- Isi tabel PRODUK
INSERT INTO produk (id_umkm, nama_produk, harga, stok, deskripsi) VALUES
(1,'Kopi Robusta Ijen',45000,50,'Kopi lereng Ijen, sangrai lokal'),
(2,'Batik Tulis Motif Ijen',150000,10,'Batik motif khas Banyuwangi');


DESC umkm;

DROP TABLE IF EXISTS transaksi;
CREATE TABLE transaksi (
    id_transaksi INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_umkm INT(11) NOT NULL,
    id_produk INT(11) NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(15,2) NOT NULL,
    tanggal_transaksi DATE NOT NULL,
    FOREIGN KEY (id_umkm) REFERENCES umkm(id_umkm),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

INSERT INTO transaksi (id_umkm, id_produk, jumlah, total_harga, tanggal_transaksi)
VALUES 
(1, 1, 5, 225000, '2024-10-10'),
(2, 2, 2, 300000, '2024-10-11');


SELECT * FROM umkm;
DESCRIBE transaksi;

CREATE TABLE IF NOT EXISTS riwayat_transaksi (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT,
    aksi ENUM('UPDATE', 'DELETE') NOT NULL,
    data_lama TEXT,
    data_baru TEXT,
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi)
);

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Isi admin default (username: admin, password: 12345)
INSERT INTO admin (username, password)
VALUES ('admin', MD5('12345'));
