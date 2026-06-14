-- =============================================
-- TUGAS 2 - Database Perpustakaan
-- =============================================

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    penulis VARCHAR(100),
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    stok INT
);

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 10),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 5),
('Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 7);


-- =============================================
-- TUGAS 3 - Database Buku Tamu
-- =============================================

CREATE DATABASE IF NOT EXISTS db_webdasar;
USE db_webdasar;

CREATE TABLE IF NOT EXISTS buku_tamu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    asal VARCHAR(100) NOT NULL,
    komentar TEXT NOT NULL,
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku_tamu (nama, asal, komentar) VALUES
('Rina Kusuma', 'Bandung', 'Tempatnya nyaman dan bersih, pasti akan kembali lagi!'),
('Hendra Saputra', 'Jakarta', 'Pelayanannya ramah, sangat direkomendasikan.'),
('Dewi Lestari', 'Surabaya', 'Pengalaman yang menyenangkan, terima kasih!');
