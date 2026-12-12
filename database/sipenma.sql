CREATE DATABASE IF NOT EXISTS sipenma
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sipenma;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    angkatan VARCHAR(4) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(20) NOT NULL UNIQUE,
    nama_mk VARCHAR(100) NOT NULL,
    sks TINYINT UNSIGNED NOT NULL
);

CREATE TABLE IF NOT EXISTS nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT NOT NULL,
    mata_kuliah_id INT NOT NULL,
    nilai_tugas DECIMAL(5,2) NOT NULL,
    nilai_uts DECIMAL(5,2) NOT NULL,
    nilai_uas DECIMAL(5,2) NOT NULL,
    nilai_akhir DECIMAL(5,2) NOT NULL,
    predikat CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nilai_mahasiswa FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_nilai_matakuliah FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY unik_nilai_mahasiswa_mk (mahasiswa_id, mata_kuliah_id)
);

INSERT IGNORE INTO mahasiswa (nim, nama, jurusan, angkatan) VALUES
('701250104', 'Mahasiswa Contoh', 'Sistem Informasi', '2025'),
('701250105', 'Andi Pratama', 'Sistem Informasi', '2025'),
('701250106', 'Siti Aisyah', 'Sistem Informasi', '2025');

INSERT IGNORE INTO mata_kuliah (kode_mk, nama_mk, sks) VALUES
('SIF63004', 'Pemrograman Web 2', 3),
('SIF63002', 'Basis Data', 3),
('SIF63003', 'Analisis dan Perancangan Sistem', 3);

INSERT IGNORE INTO nilai (mahasiswa_id, mata_kuliah_id, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, predikat)
SELECT m.id, mk.id, 85, 80, 90, 85.5, 'A'
FROM mahasiswa m CROSS JOIN mata_kuliah mk
WHERE m.nim='701250104' AND mk.kode_mk='SIF63004';
