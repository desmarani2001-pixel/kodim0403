<?php
session_start();
include "../config/koneksi.php";

// Cek session login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Ambil data admin yang login
$admin_username = $_SESSION['admin'];
$query_admin = mysqli_query($conn, "SELECT * FROM admin WHERE username='$admin_username'");
$admin = mysqli_fetch_assoc($query_admin);

// ==================== STATISTIK BERITA ====================
// Total berita per bulan (12 bulan terakhir)
$stat_berita_bulanan = [];
for($i = 11; $i >= 0; $i--) {
    $bulan = date('Y-m', strtotime("-$i months"));
    $bulan_ini = date('Y-m', strtotime("-$i months"));
    
    $query = "SELECT COUNT(*) as total FROM berita WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'";
    $result = mysqli_fetch_assoc(mysqli_query($conn, $query));
    
    $nama_bulan = date('M Y', strtotime($bulan_ini . '-01'));
    $stat_berita_bulanan[] = [
        'bulan' => $nama_bulan,
        'total' => $result['total']
    ];
}

// Statistik berita per kategori
$berita_per_kategori = mysqli_query($conn, "
    SELECT k.nama_kategori, COUNT(b.id) as jumlah 
    FROM kategori_berita k 
    LEFT JOIN berita b ON k.id = b.id_kategori 
    GROUP BY k.id 
    ORDER BY jumlah DESC
");

// Statistik status berita
$berita_publish = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE status='publish'"))['total'];
$berita_draft = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE status='draft'"))['total'];

// ==================== STATISTIK LAPORAN ====================
// Laporan per bulan (12 bulan terakhir)
$stat_laporan_bulanan = [];
for($i = 11; $i >= 0; $i--) {
    $bulan = date('Y-m', strtotime("-$i months"));
    $bulan_ini = date('Y-m', strtotime("-$i months"));
    
    $query = "SELECT COUNT(*) as total FROM laporan WHERE DATE_FORMAT(created_at, '%Y-%m') = '$bulan_ini'";
    $result = mysqli_fetch_assoc(mysqli_query($conn, $query));
    
    $nama_bulan = date('M Y', strtotime($bulan_ini . '-01'));
    $stat_laporan_bulanan[] = [
        'bulan' => $nama_bulan,
        'total' => $result['total']
    ];
}

// Statistik status laporan
$laporan_diproses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='diproses'"))['total'];
$laporan_selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='selesai'"))['total'];
$laporan_ditolak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='ditolak'"))['total'];

// ==================== STATISTIK KONTAK ====================
$kontak_belum_dibaca = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk WHERE status='belum_dibaca'"))['total'];
$kontak_sudah_dibaca = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk WHERE status='sudah_dibaca'"))['total'];

// ==================== STATISTIK GALERI ====================
$total_galeri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri"))['total'];

// ==================== STATISTIK PENGUNJUNG (Jika ada tabel pengunjung) ====================
// Jika tidak ada tabel pengunjung, bisa dikomentari
/*
$pengunjung_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung WHERE DATE(tanggal) = CURDATE()"))['total'];
$pengunjung_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())"))['total'];
$pengunjung_tahun_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung WHERE YEAR(tanggal) = YEAR(CURDATE())"))['total'];
$total_pengunjung = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengunjung"))['total'];
*/

// Data untuk tabel statistik
$top_berita = mysqli_query($conn, "SELECT judul, views, tanggal FROM berita WHERE status='publish' ORDER BY views DESC LIMIT 5");
$top_kategori = mysqli_query($conn, "
    SELECT k.nama_kategori, COUNT(b.id) as jumlah_berita, COALESCE(SUM(b.views), 0) as total_views 
    FROM kategori_berita k 
    LEFT JOIN berita b ON k.id = b.id_kategori
    GROUP BY k.id 
    ORDER BY total_views DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* WARNA KORPORAT TNI */
        :root {
            --tni-green: #006747;
            --tni-red: #b22234;
            --tni-gold: #ffd700;
            --tni-dark: #1a2b3c;
            --tni-gray: #e9ecef;
            --tni-light: #f8fafc;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--tni-dark) 0%, #0f1a2c 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 2px solid rgba(255,215,0,0.2);
        }

        .sidebar-header img {
            width: 100px;
            height: 100px;
            margin-bottom: 1rem;
            border-radius: 50%;
            border: 3px solid var(--tni-gold);
            padding: 5px;
            background: white;
            object-fit: contain;
        }

        .sidebar-header h4 {
            font-weight: 700;
            color: white;
            margin-bottom: 0.2rem;
        }

        .sidebar-header p {
            color: var(--tni-gold);
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .sidebar-menu {
            padding: 1.5rem 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
            margin: 0.3rem 0;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--tni-gold);
        }

        .sidebar-menu a.active {
            background: rgba(255,215,0,0.1);
            color: white;
            border-left-color: var(--tni-gold);
        }

        .sidebar-menu a i {
            width: 30px;
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .sidebar-menu .menu-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.4);
            padding: 1rem 1.5rem 0.5rem;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 280px;
            padding: 20px 30px;
            transition: all 0.3s;
        }

        /* TOP NAVBAR */
        .top-navbar {
            background: white;
            border-radius: 20px;
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0;
        }

        .page-title span {
            color: var(--tni-red);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.2rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            border: 2px solid var(--tni-gold);
        }

        /* STATISTIC CARDS */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid rgba(0,103,71,0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0,103,71,0.05) 0%, transparent 70%);
            border-radius: 50%;
            transition: all 0.5s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,103,71,0.1);
            border-color: var(--tni-green);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.2rem;
        }

        .stat-change {
            font-size: 0.85rem;
            color: #28a745;
        }

        .stat-change.negative {
            color: var(--tni-red);
        }

        /* CHART CARDS */
        .chart-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--tni-gray);
        }

        .chart-title i {
            color: var(--tni-red);
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* SUMMARY CARDS */
        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--tni-gray);
        }

        .summary-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--tni-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* TABLES */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            border-top: none;
            color: #6c757d;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            vertical-align: middle;
            color: var(--tni-dark);
        }

        /* PROGRESS BARS */
        .progress-wrapper {
            margin-bottom: 1rem;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: var(--tni-gray);
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--tni-green), #008755);
            border-radius: 4px;
        }

        /* BADGES */
        .badge-stat {
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-green {
            background: rgba(0,103,71,0.1);
            color: var(--tni-green);
        }

        .badge-red {
            background: rgba(178,34,52,0.1);
            color: var(--tni-red);
        }

        .badge-yellow {
            background: rgba(255,193,7,0.1);
            color: #ffc107;
        }

        .badge-blue {
            background: rgba(23,162,184,0.1);
            color: #17a2b8;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .chart-row {
                grid-template-columns: 1fr;
            }
        }

        .toggle-sidebar {
            display: none;
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 999;
            background: var(--tni-green);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            box-shadow: 0 5px 15px rgba(0,103,71,0.3);
        }

        @media (max-width: 768px) {
            .toggle-sidebar {
                display: block;
            }
        }

        /* DATE RANGE PICKER */
        .date-range {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .date-input {
            border: 2px solid var(--tni-gray);
            border-radius: 12px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        /* INFO CARDS */
        .info-card {
            background: linear-gradient(135deg, var(--tni-dark), #0f1a2c);
            color: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 30px;
        }

        .info-card h3 {
            color: var(--tni-gold);
            margin-bottom: 1rem;
        }

        .info-card p {
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<!-- TOGGLE SIDEBAR BUTTON -->
<button class="toggle-sidebar" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="../assets/images/tugas.png" alt="Logo KODIM 0403/OKU">
        <h4>KODIM 0403/OKU</h4>
        <p>Admin Portal</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-title">Menu Utama</div>
        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="berita.php">
            <i class="fas fa-newspaper"></i>
            <span>Kelola Berita</span>
        </a>
        <a href="kategori_berita.php">
            <i class="fas fa-tags"></i>
            <span>Kategori Berita</span>
        </a>
        <a href="galeri.php">
            <i class="fas fa-images"></i>
            <span>Galeri</span>
        </a>
        <a href="struktur.php">
            <i class="fas fa-sitemap"></i>
            <span>Struktur Organisasi</span>
        </a>
        <a href="profil.php">
            <i class="fas fa-building"></i>
            <span>Profil Website</span>
        </a>

        <div class="menu-title">Manajemen</div>
        <a href="laporan.php">
            <i class="fas fa-file-alt"></i>
            <span>Laporan Masyarakat</span>
        </a>
        <a href="kontak.php">
            <i class="fas fa-envelope"></i>
            <span>Pesan Kontak</span>
        </a>
        <a href="statistik.php" class="active">
            <i class="fas fa-chart-bar"></i>
            <span>Statistik</span>
        </a>

        <div class="menu-title">Pengaturan</div>
        <a href="pengaturan.php">
            <i class="fas fa-cog"></i>
            <span>Pengaturan Website</span>
        </a>
        <a href="profil_admin.php">
            <i class="fas fa-user-cog"></i>
            <span>Profil Admin</span>
        </a>
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">
    <!-- TOP NAVBAR -->
    <div class="top-navbar">
        <h1 class="page-title">
            Statistik <span>Lengkap</span>
        </h1>
        <div class="user-profile">
            <div class="user-info">
                <div class="user-name"><?= $admin['nama_lengkap'] ?? $admin['username'] ?></div>
                <div class="user-role">Administrator</div>
            </div>
            <div class="user-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>
    </div>

    <!-- INFO CARD -->
    <div class="info-card" data-aos="fade-down">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3><i class="fas fa-chart-line me-2"></i> Statistik & Analisis Data</h3>
                <p>Halaman ini menampilkan statistik lengkap dari seluruh aktivitas website KODIM 0403/OKU. Data diperbarui secara real-time.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="date-range">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <span><?= date('d F Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="stat-row">
        <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
            <div class="stat-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-label">Total Berita</div>
            <div class="stat-number"><?= $berita_publish + $berita_draft ?></div>
            <div class="stat-change">
                <i class="fas fa-check-circle text-success me-1"></i> <?= $berita_publish ?> Publish
                <span class="ms-2"><i class="fas fa-clock text-warning me-1"></i> <?= $berita_draft ?> Draft</span>
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-label">Total Laporan</div>
            <div class="stat-number"><?= $laporan_diproses + $laporan_selesai + $laporan_ditolak ?></div>
            <div class="stat-change">
                <i class="fas fa-clock text-warning me-1"></i> <?= $laporan_diproses ?> Diproses
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-label">Total Galeri</div>
            <div class="stat-number"><?= $total_galeri ?></div>
            <div class="stat-change">
                <i class="fas fa-photo-video me-1"></i> Foto & Video
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-label">Pesan Kontak</div>
            <div class="stat-number"><?= $kontak_belum_dibaca + $kontak_sudah_dibaca ?></div>
            <div class="stat-change">
                <i class="fas fa-envelope-open text-success me-1"></i> <?= $kontak_sudah_dibaca ?> Dibaca
                <span class="ms-2"><i class="fas fa-envelope text-warning me-1"></i> <?= $kontak_belum_dibaca ?> Baru</span>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW 1 -->
    <div class="chart-row">
        <!-- Chart Berita per Bulan -->
        <div class="chart-card" data-aos="fade-right">
            <div class="chart-title">
                <i class="fas fa-chart-line"></i>
                Tren Berita 12 Bulan Terakhir
            </div>
            <div class="chart-container">
                <canvas id="chartBeritaBulanan"></canvas>
            </div>
        </div>

        <!-- Chart Status Laporan -->
        <div class="chart-card" data-aos="fade-left">
            <div class="chart-title">
                <i class="fas fa-chart-pie"></i>
                Status Laporan Masyarakat
            </div>
            <div class="chart-container">
                <canvas id="chartStatusLaporan"></canvas>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW 2 -->
    <div class="chart-row">
        <!-- Chart Berita per Kategori -->
        <div class="chart-card" data-aos="fade-right">
            <div class="chart-title">
                <i class="fas fa-chart-bar"></i>
                Distribusi Berita per Kategori
            </div>
            <div class="chart-container">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>

        <!-- Chart Laporan per Bulan -->
        <div class="chart-card" data-aos="fade-left">
            <div class="chart-title">
                <i class="fas fa-chart-bar"></i>
                Tren Laporan 12 Bulan Terakhir
            </div>
            <div class="chart-container">
                <canvas id="chartLaporanBulanan"></canvas>
            </div>
        </div>
    </div>

    <!-- SUMMARY SECTION -->
    <div class="row">
        <div class="col-md-6">
            <div class="summary-card" data-aos="fade-right">
                <div class="summary-header">
                    <div class="summary-title">
                        <i class="fas fa-trophy" style="color: var(--tni-gold);"></i>
                        Top 5 Berita Terpopuler
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul Berita</th>
                                <th>Views</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($berita = mysqli_fetch_assoc($top_berita)): ?>
                            <tr>
                                <td>
                                    <strong><?= substr($berita['judul'], 0, 40) ?><?= strlen($berita['judul']) > 40 ? '...' : '' ?></strong>
                                </td>
                                <td>
                                    <span class="badge-stat badge-green">
                                        <i class="fas fa-eye me-1"></i> <?= number_format($berita['views']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y', strtotime($berita['tanggal'])) ?></small>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="summary-card" data-aos="fade-left">
                <div class="summary-header">
                    <div class="summary-title">
                        <i class="fas fa-star" style="color: var(--tni-gold);"></i>
                        Top 5 Kategori Teraktif
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah Berita</th>
                                <th>Total Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($kategori = mysqli_fetch_assoc($top_kategori)): ?>
                            <tr>
                                <td>
                                    <strong><?= $kategori['nama_kategori'] ?></strong>
                                </td>
                                <td>
                                    <span class="badge-stat badge-blue">
                                        <i class="fas fa-newspaper me-1"></i> <?= $kategori['jumlah_berita'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-stat badge-green">
                                        <i class="fas fa-eye me-1"></i> <?= number_format($kategori['total_views']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PROGRESS SUMMARY -->
    <div class="row">
        <div class="col-md-6">
            <div class="summary-card" data-aos="fade-right">
                <div class="summary-header">
                    <div class="summary-title">
                        <i class="fas fa-percent"></i>
                        Persentase Status Laporan
                    </div>
                </div>
                <?php 
                $total_laporan_all = $laporan_diproses + $laporan_selesai + $laporan_ditolak;
                $persen_diproses = $total_laporan_all > 0 ? round(($laporan_diproses / $total_laporan_all) * 100, 1) : 0;
                $persen_selesai = $total_laporan_all > 0 ? round(($laporan_selesai / $total_laporan_all) * 100, 1) : 0;
                $persen_ditolak = $total_laporan_all > 0 ? round(($laporan_ditolak / $total_laporan_all) * 100, 1) : 0;
                ?>
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span>Diproses</span>
                        <span><strong><?= $laporan_diproses ?></strong> (<?= $persen_diproses ?>%)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: <?= $persen_diproses ?>%"></div>
                    </div>
                </div>
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span>Selesai</span>
                        <span><strong><?= $laporan_selesai ?></strong> (<?= $persen_selesai ?>%)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: <?= $persen_selesai ?>%"></div>
                    </div>
                </div>
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span>Ditolak</span>
                        <span><strong><?= $laporan_ditolak ?></strong> (<?= $persen_ditolak ?>%)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: <?= $persen_ditolak ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="summary-card" data-aos="fade-left">
                <div class="summary-header">
                    <div class="summary-title">
                        <i class="fas fa-percent"></i>
                        Persentase Status Kontak
                    </div>
                </div>
                <?php 
                $total_kontak_all = $kontak_belum_dibaca + $kontak_sudah_dibaca;
                $persen_belum_dibaca = $total_kontak_all > 0 ? round(($kontak_belum_dibaca / $total_kontak_all) * 100, 1) : 0;
                $persen_sudah_dibaca = $total_kontak_all > 0 ? round(($kontak_sudah_dibaca / $total_kontak_all) * 100, 1) : 0;
                ?>
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span>Belum Dibaca</span>
                        <span><strong><?= $kontak_belum_dibaca ?></strong> (<?= $persen_belum_dibaca ?>%)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: <?= $persen_belum_dibaca ?>%"></div>
                    </div>
                </div>
                <div class="progress-wrapper">
                    <div class="progress-label">
                        <span>Sudah Dibaca</span>
                        <span><strong><?= $kontak_sudah_dibaca ?></strong> (<?= $persen_sudah_dibaca ?>%)</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: <?= $persen_sudah_dibaca ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- EXPORT BUTTONS -->
    <div class="text-end mb-4">
        <button class="btn-add me-2" onclick="exportToPDF()">
            <i class="fas fa-file-pdf"></i> Export PDF
        </button>
        <button class="btn-add" onclick="exportToExcel()">
            <i class="fas fa-file-excel"></i> Export Excel
        </button>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true
    });

    // Toggle Sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // Chart Berita Bulanan
    const ctxBeritaBulanan = document.getElementById('chartBeritaBulanan').getContext('2d');
    new Chart(ctxBeritaBulanan, {
        type: 'line',
        data: {
            labels: [<?php foreach($stat_berita_bulanan as $data): ?>'<?= $data['bulan'] ?>',<?php endforeach; ?>],
            datasets: [{
                label: 'Jumlah Berita',
                data: [<?php foreach($stat_berita_bulanan as $data): ?><?= $data['total'] ?>,<?php endforeach; ?>],
                borderColor: '#006747',
                backgroundColor: 'rgba(0,103,71,0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#006747',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });

    // Chart Status Laporan
    const ctxStatusLaporan = document.getElementById('chartStatusLaporan').getContext('2d');
    new Chart(ctxStatusLaporan, {
        type: 'doughnut',
        data: {
            labels: ['Diproses', 'Selesai', 'Ditolak'],
            datasets: [{
                data: [<?= $laporan_diproses ?>, <?= $laporan_selesai ?>, <?= $laporan_ditolak ?>],
                backgroundColor: [
                    '#ffc107',
                    '#006747',
                    '#b22234'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Chart Kategori Berita
    const ctxKategori = document.getElementById('chartKategori').getContext('2d');
    new Chart(ctxKategori, {
        type: 'bar',
        data: {
            labels: [<?php 
                mysqli_data_seek($berita_per_kategori, 0);
                while($kat = mysqli_fetch_assoc($berita_per_kategori)): 
            ?>'<?= $kat['nama_kategori'] ?>',<?php endwhile; ?>],
            datasets: [{
                label: 'Jumlah Berita',
                data: [<?php 
                    mysqli_data_seek($berita_per_kategori, 0);
                    while($kat = mysqli_fetch_assoc($berita_per_kategori)): 
                ?><?= $kat['jumlah'] ?>,<?php endwhile; ?>],
                backgroundColor: '#006747',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });

    // Chart Laporan Bulanan
    const ctxLaporanBulanan = document.getElementById('chartLaporanBulanan').getContext('2d');
    new Chart(ctxLaporanBulanan, {
        type: 'bar',
        data: {
            labels: [<?php foreach($stat_laporan_bulanan as $data): ?>'<?= $data['bulan'] ?>',<?php endforeach; ?>],
            datasets: [{
                label: 'Jumlah Laporan',
                data: [<?php foreach($stat_laporan_bulanan as $data): ?><?= $data['total'] ?>,<?php endforeach; ?>],
                backgroundColor: '#b22234',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });

    // Export functions (placeholder)
    function exportToPDF() {
        alert('Fitur export PDF akan segera tersedia!');
    }

    function exportToExcel() {
        alert('Fitur export Excel akan segera tersedia!');
    }
</script>
</body>
</html>