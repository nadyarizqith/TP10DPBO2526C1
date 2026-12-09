CREATE DATABASE IF NOT EXISTS db_kpop_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kpop_agency;

DROP TABLE IF EXISTS album;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS grup;
DROP TABLE IF EXISTS agensi;

CREATE TABLE agensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_agensi VARCHAR(100) NOT NULL,
    tahun_berdiri INT NOT NULL,
    kota VARCHAR(50) NOT NULL
);

CREATE TABLE grup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_grup VARCHAR(100) NOT NULL,
    tahun_debut INT NOT NULL,
    konsep VARCHAR(100) NOT NULL,
    id_agensi INT NOT NULL,
    FOREIGN KEY (id_agensi) REFERENCES agensi(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- id_grup boleh NULL: trainee belum memiliki grup
CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_panggung VARCHAR(100) NOT NULL,
    nama_asli VARCHAR(100) NOT NULL,
    posisi VARCHAR(100) NOT NULL,
    tahun_masuk_trainee INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Trainee',
    id_grup INT NULL,
    FOREIGN KEY (id_grup) REFERENCES grup(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE album (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    tahun_rilis INT NOT NULL,
    jenis VARCHAR(20) NOT NULL,
    id_grup INT NOT NULL,
    FOREIGN KEY (id_grup) REFERENCES grup(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Data fiktif
INSERT INTO agensi (nama_agensi, tahun_berdiri, kota) VALUES
('Starlight Entertainment', 2012, 'Seoul'),
('Nova Records', 2018, 'Busan');

INSERT INTO grup (nama_grup, tahun_debut, konsep, id_agensi) VALUES
('LUNARIS', 2020, 'Dreamy Fantasy', 1),
('VELOCE', 2022, 'Hip-Hop Energetic', 1),
('AURORA 7', 2024, 'Fresh Teen Pop', 2);

INSERT INTO anggota (nama_panggung, nama_asli, posisi, tahun_masuk_trainee, status, id_grup) VALUES
('Seora', 'Han Seo-ra', 'Leader, Main Vocal', 2016, 'Debut', 1),
('Mina', 'Choi Mi-na', 'Main Dancer', 2017, 'Debut', 1),
('Jiho', 'Kang Ji-ho', 'Leader, Main Rapper', 2018, 'Debut', 2),
('Taeyang', 'Park Tae-yang', 'Lead Vocal', 2019, 'Debut', 2),
('Yuna', 'Lee Yu-na', 'Center, Visual', 2021, 'Debut', 3),
('Haneul', 'Yoon Ha-neul', 'Vocal', 2024, 'Trainee', NULL),
('Minjae', 'Oh Min-jae', 'Rapper', 2023, 'Trainee', NULL),
('Dahee', 'Jung Da-hee', 'Dancer', 2025, 'Trainee', NULL);

INSERT INTO album (judul, tahun_rilis, jenis, id_grup) VALUES
('Moonlit Dream', 2020, 'Single', 1),
('Starfall', 2021, 'Mini Album', 1),
('Rush Hour', 2022, 'Mini Album', 2),
('Velocity', 2023, 'Full Album', 2),
('First Light', 2024, 'Single', 3);
