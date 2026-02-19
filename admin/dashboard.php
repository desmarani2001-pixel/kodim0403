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

// Hitung total data untuk statistik
$total_berita = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita"))['total'];
$total_berita_publish = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE status='publish'"))['total'];
$total_berita_draft = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE status='draft'"))['total'];

$total_laporan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan"))['total'];
$laporan_diproses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='diproses'"))['total'];
$laporan_selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='selesai'"))['total'];
$laporan_ditolak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan WHERE status='ditolak'"))['total'];

$total_galeri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri"))['total'];
$total_kontak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk"))['total'];
$total_kontak_belum_dibaca = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk WHERE status='belum_dibaca'"))['total'];

// Ambil 5 berita terbaru
$berita_terbaru = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 5");

// Ambil 5 laporan terbaru
$laporan_terbaru = mysqli_query($conn, "SELECT * FROM laporan ORDER BY created_at DESC LIMIT 5");

// Ambil 5 pesan kontak terbaru
$kontak_terbaru = mysqli_query($conn, "SELECT * FROM kontak_masuk ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .stat-card:hover::before {
            transform: scale(1.5);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        .stat-detail {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .stat-detail i {
            color: var(--tni-green);
            margin-right: 5px;
        }

        /* CHARTS */
        .chart-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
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
        }

        .chart-title i {
            color: var(--tni-red);
        }

        /* TABLES */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--tni-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            background: var(--tni-green);
            color: white;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-add:hover {
            background: #008755;
            transform: scale(1.05);
            color: white;
        }

        .btn-view {
            background: var(--tni-gold);
            color: var(--tni-dark);
            border: none;
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-view:hover {
            background: #e6c200;
            transform: scale(1.05);
        }

        .btn-edit {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #138496;
        }

        .btn-delete {
            background: var(--tni-red);
            color: white;
            border: none;
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #8b1a1a;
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

        .badge-status {
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-publish {
            background: rgba(0,103,71,0.1);
            color: var(--tni-green);
        }

        .badge-draft {
            background: rgba(108,117,125,0.1);
            color: #6c757d;
        }

        .badge-diproses {
            background: rgba(255,193,7,0.1);
            color: #ffc107;
        }

        .badge-selesai {
            background: rgba(0,103,71,0.1);
            color: var(--tni-green);
        }

        .badge-ditolak {
            background: rgba(178,34,52,0.1);
            color: var(--tni-red);
        }

        .badge-belum_dibaca {
            background: rgba(23,162,184,0.1);
            color: #17a2b8;
        }

        /* QUICK ACTIONS */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 1.2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            text-decoration: none;
            color: var(--tni-dark);
            border: 1px solid rgba(0,103,71,0.1);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
            color: var(--tni-green);
        }

        .action-card i {
            font-size: 2rem;
            color: var(--tni-green);
            margin-bottom: 0.5rem;
        }

        .action-card span {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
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

        /* TOGGLE BUTTON */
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

        /* LOGO STYLE */
        .logo-garuda {
            height: 50px;
            width: auto;
            border-radius: 50%;
            border: 2px solid var(--tni-gold);
            padding: 3px;
            background: white;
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
        <!-- LOGO DENGAN GAMBAR tugas.png -->
        <img src="../assets/images/tugas.png" alt="Logo KODIM 0403/OKU" class="logo-garuda" style="width: 100px; height: 100px;">
        <h4>KODIM 0403/OKU</h4>
        <p>Admin Portal</p>
    </div>

    <div class="sidebar-menu">
        <div class="menu-title">Menu Utama</div>
        <a href="dashboard.php" class="active">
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
            <?php if($laporan_diproses > 0): ?>
                <span class="badge bg-warning ms-auto"><?= $laporan_diproses ?></span>
            <?php endif; ?>
        </a>
        <a href="kontak.php">
            <i class="fas fa-envelope"></i>
            <span>Pesan Kontak</span>
            <?php if($total_kontak_belum_dibaca > 0): ?>
                <span class="badge bg-danger ms-auto"><?= $total_kontak_belum_dibaca ?></span>
            <?php endif; ?>
        </a>
        <a href="statistik.php">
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
            Dashboard <span>Admin</span>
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

    <!-- STATISTIC CARDS -->
    <div class="stat-row">
        <div class="stat-card" data-aos="fade-up">
            <div class="stat-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-label">Total Berita</div>
            <div class="stat-number"><?= $total_berita ?></div>
            <div class="stat-detail">
                <i class="fas fa-check-circle"></i> <?= $total_berita_publish ?> Publish • 
                <i class="fas fa-clock"></i> <?= $total_berita_draft ?> Draft
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-label">Total Laporan</div>
            <div class="stat-number"><?= $total_laporan ?></div>
            <div class="stat-detail">
                <i class="fas fa-clock"></i> <?= $laporan_diproses ?> Diproses • 
                <i class="fas fa-check-circle"></i> <?= $laporan_selesai ?> Selesai
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-label">Total Galeri</div>
            <div class="stat-number"><?= $total_galeri ?></div>
            <div class="stat-detail">
                <i class="fas fa-photo-video"></i> Foto & Video
            </div>
        </div>

        <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-label">Pesan Kontak</div>
            <div class="stat-number"><?= $total_kontak ?></div>
            <div class="stat-detail">
                <i class="fas fa-envelope-open"></i> <?= $total_kontak_belum_dibaca ?> Belum Dibaca
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions">
        <a href="tambah_berita.php" class="action-card" data-aos="fade-up">
            <i class="fas fa-plus-circle"></i>
            <span>Tambah Berita</span>
        </a>
        <a href="tambah_galeri.php" class="action-card" data-aos="fade-up" data-aos-delay="50">
            <i class="fas fa-upload"></i>
            <span>Upload Galeri</span>
        </a>
        <a href="laporan.php" class="action-card" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-clipboard-list"></i>
            <span>Kelola Laporan</span>
        </a>
        <a href="kontak.php" class="action-card" data-aos="fade-up" data-aos-delay="150">
            <i class="fas fa-reply"></i>
            <span>Balas Pesan</span>
        </a>
        <a href="pengaturan.php" class="action-card" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-sliders-h"></i>
            <span>Pengaturan</span>
        </a>
    </div>

    <!-- CHARTS -->
    <div class="chart-row">
        <!-- Chart Berita per Kategori -->
        <div class="chart-card" data-aos="fade-right">
            <div class="chart-title">
                <i class="fas fa-chart-pie"></i>
                Statistik Berita per Kategori
            </div>
            <canvas id="chartKategori" style="width:100%; height:300px;"></canvas>
        </div>

        <!-- Chart Status Laporan -->
        <div class="chart-card" data-aos="fade-left">
            <div class="chart-title">
                <i class="fas fa-chart-bar"></i>
                Status Laporan Masyarakat
            </div>
            <canvas id="chartLaporan" style="width:100%; height:300px;"></canvas>
        </div>
    </div>

    <!-- TABEL BERITA TERBARU -->
    <div class="table-card" data-aos="fade-up">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-newspaper" style="color: var(--tni-red);"></i>
                Berita Terbaru
            </div>
            <a href="tambah_berita.php" class="btn-add">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($berita = mysqli_fetch_assoc($berita_terbaru)): ?>
                    <tr>
                        <td>
                            <strong><?= substr($berita['judul'], 0, 50) ?><?= strlen($berita['judul']) > 50 ? '...' : '' ?></strong>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark"><?= $berita['kategori'] ?? 'Umum' ?></span>
                        </td>
                        <td>
                            <i class="far fa-calendar-alt me-1"></i> 
                            <?= date('d/m/Y H:i', strtotime($berita['tanggal'])) ?>
                        </td>
                        <td>
                            <?php if($berita['status'] == 'publish'): ?>
                                <span class="badge-status badge-publish">Published</span>
                            <?php else: ?>
                                <span class="badge-status badge-draft">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_berita.php?id=<?= $berita['id'] ?>" class="btn-edit me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="hapus_berita.php?id=<?= $berita['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="text-end mt-3">
            <a href="berita.php" class="btn-view">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- ROW UNTUK 2 TABEL -->
    <div class="row">
        <div class="col-md-6">
            <!-- TABEL LAPORAN TERBARU -->
            <div class="table-card" data-aos="fade-right">
                <div class="table-header">
                    <div class="table-title">
                        <i class="fas fa-file-alt" style="color: var(--tni-red);"></i>
                        Laporan Terbaru
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($laporan = mysqli_fetch_assoc($laporan_terbaru)): ?>
                            <tr>
                                <td>
                                    <strong><?= $laporan['no_tiket'] ?></strong>
                                </td>
                                <td><?= $laporan['nama'] ?></td>
                                <td>
                                    <?php if($laporan['status'] == 'diproses'): ?>
                                        <span class="badge-status badge-diproses">Diproses</span>
                                    <?php elseif($laporan['status'] == 'selesai'): ?>
                                        <span class="badge-status badge-selesai">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-ditolak">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="detail_laporan.php?id=<?= $laporan['id'] ?>" class="btn-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-end mt-3">
                    <a href="laporan.php" class="btn-view">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <!-- TABEL KONTAK TERBARU -->
            <div class="table-card" data-aos="fade-left">
                <div class="table-header">
                    <div class="table-title">
                        <i class="fas fa-envelope" style="color: var(--tni-red);"></i>
                        Pesan Kontak Terbaru
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($kontak = mysqli_fetch_assoc($kontak_terbaru)): ?>
                            <tr>
                                <td><?= $kontak['nama'] ?></td>
                                <td><?= $kontak['email'] ?></td>
                                <td>
                                    <?php if($kontak['status'] == 'belum_dibaca'): ?>
                                        <span class="badge-status badge-belum_dibaca">Belum Dibaca</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-selesai">Sudah Dibaca</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="detail_kontak.php?id=<?= $kontak['id'] ?>" class="btn-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-end mt-3">
                    <a href="kontak.php" class="btn-view">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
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

    // Chart Kategori Berita
    const ctxKategori = document.getElementById('chartKategori').getContext('2d');
    new Chart(ctxKategori, {
        type: 'pie',
        data: {
            labels: ['Kegiatan TNI', 'Pembangunan', 'Rekrutmen', 'Bakti Sosial', 'Lainnya'],
            datasets: [{
                data: [12, 8, 5, 4, 3],
                backgroundColor: [
                    '#006747',
                    '#b22234',
                    '#ffd700',
                    '#17a2b8',
                    '#6c757d'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Chart Status Laporan
    const ctxLaporan = document.getElementById('chartLaporan').getContext('2d');
    new Chart(ctxLaporan, {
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
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Auto hide alert after 3 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>
</body>
</html>