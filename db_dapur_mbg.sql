CREATE DATABASE IF NOT EXISTS db_dapur_mbg;
USE db_dapur_mbg;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'Administrator',
    status VARCHAR(20) NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS petugas (
    id_petugas VARCHAR(20) PRIMARY KEY,
    nama_petugas VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS unit_dapur (
    id_unit_dapur VARCHAR(20) PRIMARY KEY,
    nama_unit_dapur VARCHAR(100) NOT NULL,
    alamat_unit_dapur TEXT NOT NULL,
    wilayah VARCHAR(50) NOT NULL,
    penanggung_jawab VARCHAR(100) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS bahan (
    id_bahan VARCHAR(20) PRIMARY KEY,
    nama_bahan VARCHAR(100) NOT NULL,
    jenis_bahan VARCHAR(50) NOT NULL,
    satuan VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS form_logistik (
    id_form_logistik INT AUTO_INCREMENT PRIMARY KEY,
    nomor_form VARCHAR(50) NOT NULL,
    tanggal_form DATE NOT NULL,
    jenis_logistik VARCHAR(50) NOT NULL,
    id_unit_dapur VARCHAR(20) NOT NULL,
    id_petugas VARCHAR(20) NOT NULL,
    keterangan_umum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas),
    FOREIGN KEY (id_unit_dapur) REFERENCES unit_dapur(id_unit_dapur)
);

CREATE TABLE IF NOT EXISTS detail_logistik (
    id_detail_logistik INT AUTO_INCREMENT PRIMARY KEY,
    id_form_logistik INT NOT NULL,
    id_bahan VARCHAR(20) NOT NULL,
    jumlah_masuk DECIMAL(10,2) NOT NULL DEFAULT 0,
    jumlah_keluar DECIMAL(10,2) NOT NULL DEFAULT 0,
    stok_akhir DECIMAL(10,2) NOT NULL DEFAULT 0,
    keterangan TEXT,
    FOREIGN KEY (id_form_logistik) REFERENCES form_logistik(id_form_logistik) ON DELETE CASCADE,
    FOREIGN KEY (id_bahan) REFERENCES bahan(id_bahan)
);

CREATE TABLE IF NOT EXISTS buffer_stock (
    id_buffer INT AUTO_INCREMENT PRIMARY KEY,
    nomor_form VARCHAR(50) NOT NULL,
    tanggal_cek DATE NOT NULL,
    id_unit_dapur VARCHAR(20) NOT NULL,
    id_petugas VARCHAR(20) NOT NULL,
    keterangan_umum TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas),
    FOREIGN KEY (id_unit_dapur) REFERENCES unit_dapur(id_unit_dapur)
);

CREATE TABLE IF NOT EXISTS detail_buffer_stock (
    id_buffer INT NOT NULL,
    id_bahan VARCHAR(20) NOT NULL,
    stok_saat_ini DECIMAL(10,2) NOT NULL DEFAULT 0,
    kebutuhan_harian DECIMAL(10,2) NOT NULL DEFAULT 0,
    cukup_untuk_hari INT NOT NULL DEFAULT 0,
    status_stok VARCHAR(20) NOT NULL,
    keterangan TEXT,
    PRIMARY KEY (id_buffer, id_bahan),
    FOREIGN KEY (id_buffer) REFERENCES buffer_stock(id_buffer) ON DELETE CASCADE,
    FOREIGN KEY (id_bahan) REFERENCES bahan(id_bahan)
);

-- Default admin user (username: admin, password: admin123)
INSERT IGNORE INTO users (username, password, nama_lengkap, role, status)
VALUES ('admin', '$2y$10$Sw.VDgsCuhXixZiziLr3TOrHQnvpby2WCNC0/IIu0lcUBr9uoHCDO', 'Administrator', 'Administrator', 'Aktif');

-- Dummy master data
INSERT IGNORE INTO petugas (id_petugas, nama_petugas, jabatan) VALUES ('P001', 'Budi Santoso', 'Kepala Dapur'), ('P002', 'Siti Aminah', 'Staff Logistik');
INSERT IGNORE INTO unit_dapur (id_unit_dapur, nama_unit_dapur, alamat_unit_dapur, wilayah, penanggung_jawab) VALUES ('UD001', 'SPPG Jakut Koja Tugu Utara 1', 'Kp. Beting Remaja No. 36 RT 05 RW 019, Kel. Tugu Utara, Kec. Koja, Jakarta Utara', 'Jakarta Utara', 'Kepala Unit SPPG');
INSERT IGNORE INTO bahan (id_bahan, nama_bahan, jenis_bahan, satuan) VALUES ('B001', 'Beras', 'Bahan Pokok', 'Kg'), ('B002', 'Minyak Goreng', 'Bahan Pokok', 'Liter');
