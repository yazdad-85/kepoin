-- SQL untuk membuat tabel layanan BK
-- Fitur Pencatatan Layanan BK

-- Tabel utama layanan BK
CREATE TABLE IF NOT EXISTS layanan_bk (
    layanan_id INT(11) NOT NULL AUTO_INCREMENT,
    tanggal_pelaksanaan DATE NOT NULL,
    jenis_layanan ENUM('Layanan Klasikal', 'Bimbingan Kelompok', 'Konseling Kelompok', 'Konsultasi', 'Mediasi', 'Layanan Advokasi', 'Layanan Peminatan', 'Lainnya') NOT NULL,
    topik_materi VARCHAR(255) NOT NULL,
    bidang_layanan ENUM('Pribadi', 'Sosial', 'Belajar', 'Karir') NOT NULL,
    sasaran_layanan ENUM('Satu Kelas', 'Kelompok Siswa', 'Individu') NOT NULL,
    kelas_id INT(11) NULL DEFAULT NULL,
    jumlah_peserta INT(11) NOT NULL DEFAULT 0,
    uraian_kegiatan TEXT NULL,
    evaluasi_proses TEXT NULL,
    evaluasi_hasil TEXT NULL,
    lampiran_foto VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT(11) NOT NULL,
    PRIMARY KEY (layanan_id),
    INDEX idx_tanggal (tanggal_pelaksanaan),
    INDEX idx_jenis_layanan (jenis_layanan),
    INDEX idx_bidang_layanan (bidang_layanan),
    INDEX idx_kelas_id (kelas_id),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel detail peserta layanan BK
CREATE TABLE IF NOT EXISTS layanan_bk_peserta (
    peserta_id INT(11) NOT NULL AUTO_INCREMENT,
    layanan_id INT(11) NOT NULL,
    siswa_id INT(11) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (peserta_id),
    UNIQUE KEY unique_layanan_siswa (layanan_id, siswa_id),
    INDEX idx_layanan_id (layanan_id),
    INDEX idx_siswa_id (siswa_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan kolom ke tabel kelas jika belum ada
-- ALTER TABLE kelas ADD COLUMN IF NOT EXISTS kelas_nama VARCHAR(100) NOT NULL;

-- Tambahkan foreign key constraints
ALTER TABLE layanan_bk 
ADD CONSTRAINT fk_layanan_bk_kelas 
FOREIGN KEY (kelas_id) REFERENCES kelas(kelas_id) 
ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE layanan_bk 
ADD CONSTRAINT fk_layanan_bk_user 
FOREIGN KEY (created_by) REFERENCES user(user_id) 
ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE layanan_bk_peserta 
ADD CONSTRAINT fk_layanan_peserta_layanan 
FOREIGN KEY (layanan_id) REFERENCES layanan_bk(layanan_id) 
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE layanan_bk_peserta 
ADD CONSTRAINT fk_layanan_peserta_siswa 
FOREIGN KEY (siswa_id) REFERENCES siswa(siswa_id) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- Insert data contoh untuk testing (opsional)
-- INSERT INTO layanan_bk (tanggal_pelaksanaan, jenis_layanan, topik_materi, bidang_layanan, sasaran_layanan, kelas_id, jumlah_peserta, uraian_kegiatan, evaluasi_proses, evaluasi_hasil, created_by) 
-- VALUES 
-- ('2024-01-15', 'Layanan Klasikal', 'Etika Pergaulan di Media Sosial', 'Sosial', 'Satu Kelas', 1, 30, 'Memberikan pemahaman tentang etika dalam menggunakan media sosial', 'Siswa antusias dan aktif bertanya', 'Siswa menunjukkan pemahaman yang baik', 1),
-- ('2024-01-20', 'Bimbingan Kelompok', 'Strategi Lulus Ujian Nasional', 'Belajar', 'Kelompok Siswa', NULL, 15, 'Membimbing kelompok siswa dalam menyusun strategi belajar untuk UN', 'Siswa berpartisipasi aktif dalam diskusi', 'Siswa dapat menyusun rencana belajar yang terstruktur', 1);
