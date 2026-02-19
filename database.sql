-- =====================================================
-- MEMBUAT DATABASE BARU
-- =====================================================
CREATE DATABASE IF NOT EXISTS tni_mil_id;
USE tni_mil_id;

-- =====================================================
-- 1. TABEL ADMIN (Sesuai dengan login.php)
-- =====================================================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    email VARCHAR(100),
    foto VARCHAR(255),
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: 123456 menggunakan MD5)
INSERT INTO admin (username, password, nama_lengkap, email) VALUES
('admin', MD5('123456'), 'Administrator', 'admin@tnimil.id'),
('humas', MD5('123456'), 'Humas TNI', 'humas@tnimil.id');

-- =====================================================
-- 2. TABEL BERITA (Sesuai dengan index.php)
-- =====================================================
CREATE TABLE berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    isi TEXT,
    gambar VARCHAR(255),
    kategori VARCHAR(100) DEFAULT 'Umum',
    penulis VARCHAR(100) DEFAULT 'Humas TNI',
    views INT DEFAULT 0,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('publish', 'draft') DEFAULT 'publish'
);

-- =====================================================
-- 3. TABEL KATEGORI BERITA
-- =====================================================
CREATE TABLE kategori_berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data kategori
INSERT INTO kategori_berita (nama_kategori, slug, deskripsi) VALUES
('Kegiatan TNI', 'kegiatan-tni', 'Berita tentang kegiatan operasional dan non-operasional TNI'),
('Pembangunan', 'pembangunan', 'Program pembangunan yang melibatkan TNI'),
('Pengumuman', 'pengumuman', 'Pengumuman resmi dari institusi TNI'),
('Rekrutmen', 'rekrutmen', 'Informasi penerimaan prajurit TNI'),
('Latihan', 'latihan', 'Kegiatan latihan dan pendidikan prajurit'),
('Bakti Sosial', 'bakti-sosial', 'Kegiatan pengabdian masyarakat oleh TNI');

-- =====================================================
-- 4. TABEL STRUKTUR ORGANISASI
-- =====================================================
CREATE TABLE struktur_organisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    nip VARCHAR(50),
    pangkat VARCHAR(100),
    jabatan VARCHAR(255) NOT NULL,
    foto VARCHAR(255),
    parent_id INT DEFAULT 0,
    level INT DEFAULT 1,
    urutan INT DEFAULT 0,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data struktur organisasi (Kodam II/Sriwijaya)
INSERT INTO struktur_organisasi (nama, pangkat, jabatan, parent_id, level, urutan) VALUES
('Panglima Kodam II/Sriwijaya', 'Mayjen TNI', 'Pangdam II/Sriwijaya', 0, 1, 1),
('Wakil Panglima Kodam II/Sriwijaya', 'Brigjen TNI', 'Wakil Pangdam II/Sriwijaya', 1, 2, 1),
('Kepala Staf Kodam II/Sriwijaya', 'Brigjen TNI', 'Kasdam II/Sriwijaya', 1, 2, 2),
('Inspektorat Kodam II/Sriwijaya', 'Kolonel', 'Irjen II/Sriwijaya', 1, 2, 3),
('Kepala Staf Angkatan Darat', 'Jenderal TNI', 'KASAD', 0, 1, 1);

-- =====================================================
-- 5. TABEL GALERI
-- =====================================================
CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    file VARCHAR(255) NOT NULL,
    tipe ENUM('foto', 'video') DEFAULT 'foto',
    kategori VARCHAR(100) DEFAULT 'Umum',
    tanggal DATE DEFAULT CURDATE(),
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 6. TABEL LAPORAN MASYARAKAT
-- =====================================================
CREATE TABLE laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_tiket VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(255) NOT NULL,
    nik VARCHAR(16),
    email VARCHAR(255) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    alamat TEXT,
    kategori VARCHAR(100) NOT NULL,
    judul_laporan VARCHAR(255) NOT NULL,
    isi_laporan TEXT NOT NULL,
    bukti VARCHAR(255),
    status ENUM('diproses', 'selesai', 'ditolak') DEFAULT 'diproses',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 7. TABEL KONTAK MASUK
-- =====================================================
CREATE TABLE kontak_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subjek VARCHAR(255),
    pesan TEXT NOT NULL,
    status ENUM('belum_dibaca', 'sudah_dibaca') DEFAULT 'belum_dibaca',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 8. TABEL PENGATURAN WEBSITE
-- =====================================================
CREATE TABLE pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_website VARCHAR(255) DEFAULT 'TNI Mil ID',
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    youtube VARCHAR(255),
    twitter VARCHAR(255),
    logo VARCHAR(255),
    favicon VARCHAR(255),
    tentang TEXT,
    visi TEXT,
    tugas TEXT,
    nilai TEXT,
    motto VARCHAR(255) DEFAULT '"Dari Rakyat, Oleh Rakyat, Untuk Rakyat"',
    kontak_darurat VARCHAR(50) DEFAULT '110',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default pengaturan
INSERT INTO pengaturan (nama_website, alamat, telepon, email, facebook, instagram, youtube, tentang, visi, tugas, nilai, motto, kontak_darurat) VALUES
('TNI Mil ID', 'Jalan Jenderal Sudirman No. 1, Palembang, Sumatera Selatan 30129', '(0711) 123456', 'humas@kodam-ii-sriwijaya.mil.id', 'tnimilid', '@tnimilid', 'tnimilid', 
'Website Resmi Tentara Nasional Indonesia yang menyajikan informasi terpercaya tentang kegiatan, program, dan pengabdian TNI untuk bangsa dan negara.',
'"Terwujudnya TNI yang Profesional, Modern, dan Tangguh"',
'<p>Berdasarkan Undang-Undang RI No. 34 Tahun 2004 tentang TNI, tugas pokok TNI adalah:</p>
<ul>
    <li>Menegakkan kedaulatan negara dan mempertahankan keutuhan wilayah NKRI</li>
    <li>Melindungi segenap bangsa dan seluruh tumpah darah Indonesia</li>
    <li>Melaksanakan operasi militer untuk perang dan operasi militer selain perang</li>
    <li>Ikut serta dalam tugas pemeliharaan perdamaian regional dan internasional</li>
</ul>',
'<h5>Sapta Marga</h5>
<ol>
    <li>Kami warga negara negara kesatuan Republik Indonesia</li>
    <li>Kami patriot pembela bangsa dan negara</li>
    <li>Kami ksatria yang beriman dan bertakwa kepada Tuhan YME</li>
    <li>Kami menjunjung tinggi kehormatan prajurit</li>
    <li>Kami berjuang di jalan kebenaran</li>
    <li>Kami rela berkorban untuk bangsa dan negara</li>
    <li>Kami setia kepada pemimpin dan atasan</li>
</ol>',
'"Dari Rakyat, Oleh Rakyat, Untuk Rakyat"',
'110');

-- =====================================================
-- 9. TABEL STATISTIK (untuk halaman statistik)
-- =====================================================
CREATE TABLE statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    nilai VARCHAR(50) NOT NULL,
    ikon VARCHAR(50) DEFAULT 'fas fa-chart-line',
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data statistik (sesuai dengan index.php)
INSERT INTO statistik (label, nilai, ikon, urutan) VALUES
('Personel', '35.000+', 'fas fa-users', 1),
('Korem', '12', 'fas fa-map-marked-alt', 2),
('Kodim', '72', 'fas fa-building', 3),
('Koramil', '450+', 'fas fa-flag', 4);

-- =====================================================
-- 10. TABEL PROGRAM UNGGULAN
-- =====================================================
CREATE TABLE program_unggulan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(50) DEFAULT 'fas fa-star',
    gambar VARCHAR(255),
    link VARCHAR(255),
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data program unggulan
INSERT INTO program_unggulan (judul, deskripsi, ikon, urutan) VALUES
('TMMD', 'TNI Manunggal Membangun Desa - Membangun Indonesia dari Desa', 'fas fa-home', 1),
('Bakti Sosial', 'Pengabdian untuk Masyarakat - Kesehatan, Pendidikan, Ekonomi', 'fas fa-hand-holding-heart', 2),
('Rekrutmen', 'Penerimaan Prajurit TNI - Bintara, Tamtama, Akademi', 'fas fa-user-plus', 3);

-- =====================================================
-- 11. TABEL PENGUMUMAN (untuk banner)
-- =====================================================
CREATE TABLE pengumuman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT,
    tombol_text VARCHAR(100) DEFAULT 'Info Lengkap',
    tombol_link VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default pengumuman
INSERT INTO pengumuman (judul, isi, tombol_text, tombol_link) VALUES
('Penerimaan Prajurit TNI 2026', 'Pendaftaran Calon Bintara PK TNI AD Gelombang I Tahun Anggaran 2026 telah dibuka! Persiapkan dirimu menjadi bagian dari TNI.', 'Info Lengkap', '#');

-- =====================================================
-- 12. TABEL KOMENTAR (opsional)
-- =====================================================
CREATE TABLE komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    berita_id INT,
    nama VARCHAR(255),
    email VARCHAR(255),
    komentar TEXT,
    status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (berita_id) REFERENCES berita(id) ON DELETE CASCADE
);

-- =====================================================
-- 13. TABEL SEJARAH (BARU)
-- =====================================================
CREATE TABLE IF NOT EXISTS sejarah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun VARCHAR(10) NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data sejarah default
INSERT INTO sejarah (tahun, judul, deskripsi, urutan) VALUES
('1945', 'Awal Berdiri', 'KODIM 0403/OKU berdiri sebagai bagian dari struktur pertahanan keamanan di wilayah Ogan Komering Ulu pasca kemerdekaan RI.', 1),
('1950', 'Masa Revolusi', 'Berperan aktif dalam mempertahankan kemerdekaan dan menumpas gerakan separatis di wilayah Sumatera Selatan.', 2),
('1965', 'Masa Orde Baru', 'Konsolidasi organisasi dan penguatan struktur kewilayahan di Kabupaten Ogan Komering Ulu.', 3),
('1998', 'Era Reformasi', 'Bertransformasi mengikuti paradigma baru TNI dengan tetap mempertahankan profesionalisme.', 4),
('2010', 'Modernisasi', 'Pengembangan kapabilitas dan peningkatan kualitas sumber daya manusia prajurit.', 5),
('2024', 'KODIM Modern', 'KODIM 0403/OKU terus berinovasi dalam pelayanan kepada masyarakat dan pengabdian kepada bangsa.', 6);

-- =====================================================
-- 14. TABEL MISI (BARU)
-- =====================================================
CREATE TABLE IF NOT EXISTS misi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deskripsi TEXT NOT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data misi default
INSERT INTO misi (deskripsi, urutan) VALUES
('Memelihara dan meningkatkan profesionalisme prajurit', 1),
('Membangun kekuatan pertahanan yang modern', 2),
('Menjaga kedaulatan dan keutuhan NKRI', 3),
('Membantu tugas pemerintahan dan pembangunan', 4),
('Memperkuat sinergi dengan rakyat dan instansi terkait', 5);

-- =====================================================
-- 15. TABEL TAUTAN PENTING (BARU)
-- =====================================================
CREATE TABLE IF NOT EXISTS tautan_penting (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    link VARCHAR(255) NOT NULL,
    ikon VARCHAR(50) DEFAULT 'fas fa-link',
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data tautan penting default
INSERT INTO tautan_penting (nama, link, ikon, urutan) VALUES
('TNI AD', '#', 'fas fa-shield-alt', 1),
('TNI AL', '#', 'fas fa-anchor', 2),
('TNI AU', '#', 'fas fa-fighter-jet', 3),
('Hukum', '#', 'fas fa-gavel', 4),
('Bakti TNI', '#', 'fas fa-hand-holding-heart', 5),
('Publikasi', '#', 'fas fa-download', 6),
('Agenda', '#', 'fas fa-calendar-alt', 7),
('Galeri', '#', 'fas fa-images', 8);

-- =====================================================
-- 16. TABEL KONTAK BALASAN
-- =====================================================
CREATE TABLE IF NOT EXISTS kontak_balasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kontak_id INT NOT NULL,
    admin_id INT NOT NULL,
    subjek VARCHAR(255),
    pesan TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kontak_id) REFERENCES kontak_masuk(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE CASCADE
);

-- =====================================================
-- 17. TABEL PROFIL (untuk konten dinamis)
-- =====================================================
CREATE TABLE profil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50),
    judul VARCHAR(255),
    isi TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- Tabel untuk sejarah
CREATE TABLE IF NOT EXISTS sejarah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun VARCHAR(10) NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk misi
CREATE TABLE IF NOT EXISTS misi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deskripsi TEXT NOT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk tautan penting
CREATE TABLE IF NOT EXISTS tautan_penting (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    link VARCHAR(255) NOT NULL,
    ikon VARCHAR(50) DEFAULT 'fas fa-link',
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tambahkan kolom baru ke tabel pengaturan
ALTER TABLE pengaturan 
ADD COLUMN IF NOT EXISTS visi TEXT,
ADD COLUMN IF NOT EXISTS tugas TEXT,
ADD COLUMN IF NOT EXISTS nilai TEXT,
ADD COLUMN IF NOT EXISTS motto VARCHAR(255) DEFAULT '"Dari Rakyat, Oleh Rakyat, Untuk Rakyat"',
ADD COLUMN IF NOT EXISTS kontak_darurat VARCHAR(50) DEFAULT '110';
-- =====================================================
-- INSERT SAMPLE DATA BERITA (untuk testing)
-- =====================================================
INSERT INTO berita (judul, slug, isi, kategori, tanggal) VALUES
('Pangdam II/Sriwijaya Pimpin Upacara Gelar Operasi Penegakan Ketertiban', 'pangdam-pimpin-upacara-gaktib', 'Panglima Kodam II/Sriwijaya Mayjen TNI Ujang Darwis, M.D.A., memimpin langsung Upacara Gelar Operasi Penegakan Ketertiban (Gaktib) dan Operasi Yustisi Polisi Militer Tahun Anggaran 2026. Kegiatan yang ini dilaksanakan di Lapangan Makodam II/Sriwijaya, Palembang, pada Jumat (13/02/2026), sebagai tanda dimulainya upaya penguatan disiplin prajurit di wilayah teritorial Kodam II/Sriwijaya.', 'Kegiatan TNI', '2026-02-13 08:48:00'),

('Pemeriksaan Kesehatan Calon Bintara PK TNI AD Gelombang I TA 2026', 'pemeriksaan-kesehatan-calon-bintara', 'Melalui Kesdam II/Sriwijaya, Kodam II/Sriwijaya secara resmi memulai Pemeriksaan Kesehatan (Rikes) Calon Bintara PK TNI AD Gelombang I TA 2026. Kegiatan ini berlangsung dari tanggal 12 hingga 15 Februari 2026 di Makesdam II/Swj, tahapan ini merupakan filter krusial untuk menyaring putra-putra terbaik bangsa.', 'Rekrutmen', '2026-02-12 09:29:00'),

('Kasdam II/Sriwijaya Terima Audiensi Fokal IMM Sumsel', 'kasdam-terima-audiensi-imm', 'Kasdam II/Sriwijaya, Brigjen TNI Iwan Ma''ruf Zainudin, S.E., M.M., menerima audiensi dari Forum Komunikasi Alumni Ikatan Mahasiswa Muhammadiyah Sumatera Selatan (Fokal IMM Sumsel) bertempat di Ruang Tamu Kasdam II/Sriwijaya, Palembang, Kamis (12/02/2026).', 'Kegiatan TNI', '2026-02-12 14:27:00'),

('Kodim 0430/Banyuasin Mulai Program TMMD Ke-127', 'kodim-mulai-program-tmmd', 'Kodim 0430/Banyuasin secara resmi memulai program TNI Manunggal Membangun Desa (TMMD) Ke-127 Tahun Anggaran 2026 yang dipusatkan di Desa Wonosari, Kecamatan Pulau Rimau. Upacara pembukaan yang berlangsung pada Selasa (10/2/2026) ini menjadi penanda dimulainya kolaborasi antara prajurit TNI dan masyarakat setempat.', 'Pembangunan', '2026-02-10 13:05:00'),

('Satgas Yonif 200/BN Gelar Pengobatan Gratis di Papua', 'satgas-yonif-gelar-pengobatan', 'Satgas Yonif 200/BN menunjukkan komitmennya dalam membantu masyarakat di wilayah penugasan. Pada Selasa (10/02/2026), personel kesehatan Satgas menggelar aksi sosial berupa pelayanan kesehatan dan pengobatan gratis bagi warga Kabupaten Nduga, Provinsi Papua Pegunungan.', 'Bakti Sosial', '2026-02-10 10:05:00'),

('Rapim TNI AD Tahun Anggaran 2026', 'rapim-tni-ad-2026', 'Pangdam II/Sriwijaya, Mayjen TNI Ujang Darwis, M.D.A., menghadiri Rapat Pimpinan (Rapim) TNI AD Tahun Anggaran 2026 yang diselenggarakan di Balai Kartini, Jakarta Selatan, Rabu (11/02/2026). Forum ini merupakan agenda tahunan yang krusial untuk mengevaluasi capaian kinerja sekaligus mensinkronkan kebijakan pimpinan TNI AD.', 'Kegiatan TNI', '2026-02-11 14:35:00');

-- =====================================================
-- CREATE VIEW untuk memudahkan query
-- =====================================================

-- View berita terbaru
CREATE VIEW v_berita_terbaru AS
SELECT id, judul, slug, isi, gambar, kategori, penulis, views, tanggal
FROM berita
WHERE status = 'publish'
ORDER BY tanggal DESC;

-- View statistik lengkap
CREATE VIEW v_statistik AS
SELECT * FROM statistik ORDER BY urutan;

-- =====================================================
-- CREATE PROCEDURE untuk generate slug otomatis
-- =====================================================
DELIMITER $$

CREATE PROCEDURE generate_slug_for_berita()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE berita_id INT;
    DECLARE berita_judul VARCHAR(255);
    DECLARE cur CURSOR FOR SELECT id, judul FROM berita WHERE slug IS NULL;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO berita_id, berita_judul;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        UPDATE berita 
        SET slug = LOWER(REPLACE(REPLACE(REPLACE(berita_judul, ' ', '-'), '.', ''), ',', ''))
        WHERE id = berita_id;
    END LOOP;
    
    CLOSE cur;
END$$

DELIMITER ;

-- =====================================================
-- CREATE TRIGGER untuk auto-update timestamp
-- =====================================================
DELIMITER $$

CREATE TRIGGER update_berita_timestamp 
BEFORE UPDATE ON berita
FOR EACH ROW
BEGIN
    SET NEW.tanggal = NOW();
END$$

DELIMITER ;

-- =====================================================
-- GRANT PRIVILEGES (sesuaikan dengan user Anda)
-- =====================================================
GRANT ALL PRIVILEGES ON tni_mil_id.* TO 'root'@'localhost';
FLUSH PRIVILEGES;

-- =====================================================
-- TAMPILKAN INFORMASI DATABASE
-- =====================================================
SELECT 'DATABASE TNI MIL ID BERHASIL DIBUAT!' AS 'INFO';
SELECT CONCAT('Total Tabel: ', COUNT(*)) AS 'INFORMASI' FROM information_schema.tables WHERE table_schema = 'tni_mil_id';