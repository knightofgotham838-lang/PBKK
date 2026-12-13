CREATE DATABASE IF NOT EXISTS db_siakad;
USE db_siakad;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mahasiswa (
    nrp VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(80) NOT NULL,
    angkatan YEAR NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mata_kuliah (
    kode_mk VARCHAR(15) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks TINYINT NOT NULL,
    semester TINYINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS krs (
    id_krs INT AUTO_INCREMENT PRIMARY KEY,
    nrp VARCHAR(20) NOT NULL,
    kode_mk VARCHAR(15) NOT NULL,
    tahun_ajaran VARCHAR(15) NOT NULL,
    nilai CHAR(2) DEFAULT '-',
    FOREIGN KEY (nrp) REFERENCES mahasiswa(nrp) ON DELETE CASCADE,
    FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Akademik', 'admin');

INSERT INTO mahasiswa (nrp, nama, jurusan, angkatan) VALUES
('5025221001', 'Budi Santoso', 'Teknik Informatika', 2022),
('5025221002', 'Siti Aminah', 'Sistem Informasi', 2022);

INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester) VALUES
('IF184401', 'Pemrograman Berbasis Kerangka Kerja', 3, 4),
('IF184402', 'Manajemen Basis Data', 3, 4),
('IF184403', 'Rekayasa Perangkat Lunak', 3, 4);

INSERT INTO krs (nrp, kode_mk, tahun_ajaran, nilai) VALUES
('5025221001', 'IF184401', '2025/2026', 'A'),
('5025221001', 'IF184402', '2025/2026', 'AB');
