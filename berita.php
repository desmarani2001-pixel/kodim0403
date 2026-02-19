<?php include "config/koneksi.php";

// Fungsi untuk format tanggal Indonesia
function tgl_indonesia($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecah = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Pagination
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter kategori
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query where clause
$where = "WHERE status='publish'";
if($kategori_filter) {
    $where .= " AND kategori='$kategori_filter'";
}
if($search) {
    $where .= " AND (judul LIKE '%$search%' OR isi LIKE '%$search%')";
}

// Hitung total berita
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil berita
$query = "SELECT * FROM berita $where ORDER BY tanggal DESC LIMIT $offset, $limit";
$berita = mysqli_query($conn, $query);

// Ambil semua kategori untuk filter
$kategori_all = mysqli_query($conn, "SELECT * FROM kategori_berita ORDER BY nama_kategori ASC");

// Ambil berita populer
$berita_populer = mysqli_query($conn, "SELECT * FROM berita WHERE status='publish' ORDER BY views DESC LIMIT 5");

// Ambil arsip berdasarkan bulan
$arsip = mysqli_query($conn, "SELECT DATE_FORMAT(tanggal, '%Y-%m') as bulan, 
                               DATE_FORMAT(tanggal, '%M %Y') as nama_bulan, 
                               COUNT(*) as total 
                               FROM berita 
                               WHERE status='publish' 
                               GROUP BY DATE_FORMAT(tanggal, '%Y-%m') 
                               ORDER BY bulan DESC 
                               LIMIT 6");

// Ambil data Dandim dan Kasdim
$query_dandim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Komandan%' OR jabatan LIKE '%Dandim%' LIMIT 1");
$dandim = mysqli_fetch_assoc($query_dandim);

$query_kasdim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Kepala Staf%' OR jabatan LIKE '%Kasdim%' LIMIT 1");
$kasdim = mysqli_fetch_assoc($query_kasdim);

// Jika data kosong, gunakan data default
if(!$dandim) {
    $dandim = [
        'nama' => 'Letkol Arh Yusuf Winarno S.I.P M.HAN',
        'pangkat' => 'Letnan Kolonel Arh',
        'jabatan' => 'Komandan Kodim 0403/OKU',
        'nip' => '11030041234567'
    ];
}

if(!$kasdim) {
    $kasdim = [
        'nama' => 'Mayor Inf Sariyo',
        'pangkat' => 'Mayor Inf',
        'jabatan' => 'Kepala Staf Kodim 0403/OKU',
        'nip' => '11030041234568'
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #1e2a3a;
            line-height: 1.6;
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

        /* TYPOGRAFI */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* NAVBAR TOP */
        .navbar-top {
            background: linear-gradient(135deg, var(--tni-dark) 0%, #0f1a2c 100%);
            padding: 0.5rem 0;
            font-size: 0.85rem;
            border-bottom: 3px solid var(--tni-red);
            position: relative;
            z-index: 1030;
        }
        .navbar-top a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            margin-right: 1.5rem;
            transition: all 0.3s;
            font-weight: 500;
        }
        .navbar-top a:hover {
            color: var(--tni-gold);
            transform: translateY(-2px);
        }
        .date-header {
            color: var(--tni-gold);
            font-weight: 600;
            background: rgba(255,255,255,0.1);
            padding: 0.2rem 1rem;
            border-radius: 30px;
        }

        /* NAVBAR UTAMA */
        .navbar-main {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 0.5rem 0;
            transition: all 0.3s;
        }
        .navbar-main.sticky {
            position: fixed;
            top: 0;
            width: 100%;
            animation: slideDown 0.5s;
            z-index: 1020;
        }
        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        
        /* LOGO CONTAINER */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-item {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-garuda {
            height: 50px;
            width: auto;
            border-radius: 50%;
            border: 2px solid var(--tni-gold);
            padding: 3px;
            background: white;
        }
        
        .brand-text {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--tni-green);
            line-height: 1.2;
        }
        
        .brand-sub {
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--tni-red);
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .navbar-nav .nav-link {
            color: var(--tni-dark) !important;
            font-weight: 600;
            padding: 0.7rem 1.2rem !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            position: relative;
            transition: all 0.3s;
        }
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--tni-red);
            transition: width 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: var(--tni-red) !important;
        }
        .navbar-nav .nav-link:hover::after {
            width: 70%;
        }
        .navbar-nav .nav-link.active {
            color: var(--tni-red) !important;
        }
        .navbar-nav .nav-link.active::after {
            width: 70%;
        }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, #0b2b1e 0%, #1f4a2c 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255,215,0,0.05);
            border-radius: 50%;
            animation: float 20s infinite;
        }
        
        .page-header::after {
            content: '⚔️';
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-size: 100px;
            opacity: 0.1;
            transform: rotate(-15deg);
        }
        
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        
        .page-breadcrumb {
            position: relative;
            z-index: 2;
            color: rgba(255,255,255,0.8);
        }
        
        .page-breadcrumb a {
            color: var(--tni-gold);
            text-decoration: none;
        }
        
        .page-breadcrumb a:hover {
            text-decoration: underline;
        }

        /* SEARCH BOX */
        .search-box {
            background: white;
            border-radius: 50px;
            padding: 0.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 2rem auto 0;
        }
        
        .search-box .input-group {
            border: none;
        }
        
        .search-box input {
            border: none;
            border-radius: 50px 0 0 50px;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
        }
        
        .search-box input:focus {
            box-shadow: none;
            outline: none;
        }
        
        .search-box button {
            background: var(--tni-green);
            color: white;
            border: none;
            border-radius: 0 50px 50px 0;
            padding: 0.8rem 2rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .search-box button:hover {
            background: var(--tni-red);
        }

        /* NEWS CARD */
        .news-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s;
            height: 100%;
            border: 1px solid rgba(0,103,71,0.1);
            position: relative;
        }
        
        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        
        .news-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .news-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
        }
        
        .news-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--tni-red);
            color: white;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        
        .news-content {
            padding: 1.5rem;
        }
        
        .news-date {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .news-date i {
            margin-right: 5px;
            color: var(--tni-gold);
        }
        
        .news-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .news-title a {
            color: var(--tni-dark);
            text-decoration: none;
        }
        
        .news-title a:hover {
            color: var(--tni-red);
        }
        
        .news-excerpt {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e9ecef;
            padding-top: 1rem;
        }
        
        .news-author {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .news-author i {
            margin-right: 5px;
            color: var(--tni-green);
        }
        
        .news-views {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .news-views i {
            margin-right: 5px;
            color: var(--tni-red);
        }
        
        .btn-read {
            background: transparent;
            color: var(--tni-red);
            border: 2px solid var(--tni-red);
            padding: 0.3rem 1.2rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-read:hover {
            background: var(--tni-red);
            color: white;
        }

        /* SIDEBAR WIDGETS */
        .sidebar-widget {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            border: 1px solid rgba(0,103,71,0.1);
        }
        
        .widget-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 3px solid var(--tni-gold);
            position: relative;
        }
        
        .widget-title i {
            color: var(--tni-red);
            margin-right: 10px;
        }

        /* POPULAR NEWS */
        .popular-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0.8rem 0;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .popular-item:last-child {
            border-bottom: none;
        }
        
        .popular-item:hover {
            background: rgba(0,103,71,0.05);
            padding-left: 10px;
        }
        
        .popular-number {
            width: 35px;
            height: 35px;
            background: var(--tni-gold);
            color: var(--tni-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
        }
        
        .popular-content {
            flex: 1;
        }
        
        .popular-title {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }
        
        .popular-title a {
            color: var(--tni-dark);
            text-decoration: none;
        }
        
        .popular-title a:hover {
            color: var(--tni-red);
        }
        
        .popular-views {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .popular-views i {
            color: var(--tni-gold);
            margin-right: 3px;
        }

        /* CATEGORY LIST */
        .category-list {
            list-style: none;
            padding: 0;
        }
        
        .category-item {
            margin-bottom: 0.5rem;
        }
        
        .category-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            color: var(--tni-dark);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .category-link:hover {
            background: var(--tni-green);
            color: white;
            transform: translateX(5px);
        }
        
        .category-link.active {
            background: var(--tni-red);
            color: white;
        }
        
        .category-count {
            background: rgba(255,255,255,0.2);
            padding: 0.2rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
        }

        /* ARCHIVE LIST */
        .archive-list {
            list-style: none;
            padding: 0;
        }
        
        .archive-item {
            margin-bottom: 0.5rem;
        }
        
        .archive-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            color: var(--tni-dark);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .archive-link:hover {
            background: var(--tni-green);
            color: white;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 3rem;
            justify-content: center;
        }
        
        .page-link {
            color: var(--tni-dark);
            border-radius: 50px;
            margin: 0 3px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 1rem;
        }
        
        .page-link:hover {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
        }
        
        .page-item.active .page-link {
            background: var(--tni-green);
            border-color: var(--tni-green);
            color: white;
        }
        
        .page-item.disabled .page-link {
            color: #6c757d;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .empty-state i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        
        .empty-state h4 {
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }
        
        .empty-state p {
            color: #6c757d;
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(135deg, var(--tni-dark) 0%, #0f1a2c 100%);
            color: #adb5bd;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            border-top: 5px solid var(--tni-red);
            position: relative;
            overflow: hidden;
        }
        
        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }
        
        .footer h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--tni-gold);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .footer-links a:hover {
            color: var(--tni-gold);
            transform: translateX(5px);
        }
        
        .social-links a {
            display: inline-flex;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            margin-right: 10px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .social-links a:hover {
            background: var(--tni-gold);
            color: var(--tni-dark);
            transform: translateY(-5px) rotate(360deg);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 3rem;
            padding-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
        }

        /* BACK TO TOP */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--tni-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 999;
            border: none;
            box-shadow: 0 5px 20px rgba(178,34,52,0.4);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: var(--tni-dark);
            transform: translateY(-5px);
        }

        /* LOADING ANIMATION */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s;
        }
        
        .loading.hide {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader {
            width: 80px;
            height: 80px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--tni-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            .sidebar-widget {
                margin-top: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- LOADING ANIMATION -->
<div class="loading" id="loading">
    <div class="loader"></div>
</div>

<!-- TOP BAR -->
<div class="navbar-top">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="date-header">
            <i class="far fa-calendar-alt me-1"></i> 
            <?= strftime("%A, %d %B %Y"); ?> 
            <span class="ms-2">| <?= date("H:i"); ?> WIB</span>
        </div>
        <div>
            <a href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
            <a href="#"><i class="fas fa-sitemap me-1"></i> Peta Situs</a>
            <a href="kontak.php"><i class="fas fa-envelope me-1"></i> Kontak</a>
        </div>
    </div>
</div>

<!-- NAVBAR UTAMA -->
<nav class="navbar navbar-main navbar-expand-lg" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <!-- KONTAINER LOGO -->
            <div class="logo-container">
                <div class="logo-item">
                    <img src="assets/images/tugas.png" alt="Logo KODIM" class="logo-garuda">
                </div>
            </div>
            <div class="ms-3">
                <div class="brand-text">KODIM 0403/OKU</div>
                <div class="brand-sub">WEBSITE RESMI TNI</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">BERANDA</a></li>
                <li class="nav-item"><a class="nav-link" href="profil.php">PROFIL</a></li>
                <li class="nav-item"><a class="nav-link" href="struktur.php">STRUKTUR</a></li>
                <li class="nav-item"><a class="nav-link active" href="berita.php">BERITA</a></li>
                <li class="nav-item"><a class="nav-link" href="galeri.php">GALERI</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">LAPORAN</a></li>
                <li class="nav-item"><a class="nav-link" href="kontak.php">KONTAK</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title" data-aos="fade-up">BERITA & INFORMASI</h1>
        <p class="page-breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php">Beranda</a> / <strong>Berita</strong>
        </p>
        
        <!-- Search Box -->
        <div class="search-box" data-aos="fade-up" data-aos-delay="200">
            <form method="GET" action="">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Cari berita..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit"><i class="fas fa-search me-2"></i>Cari</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- KONTEN BERITA (KIRI) -->
            <div class="col-lg-8">
                <!-- Info Filter -->
                <?php if($kategori_filter || $search): ?>
                <div class="alert alert-info mb-4" style="background: rgba(0,103,71,0.05); border-color: var(--tni-green);">
                    <i class="fas fa-filter me-2" style="color: var(--tni-green);"></i>
                    Menampilkan berita 
                    <?php if($kategori_filter): ?>
                        dengan kategori <strong><?= htmlspecialchars($kategori_filter) ?></strong>
                    <?php endif; ?>
                    <?php if($search): ?>
                        <?php if($kategori_filter): ?> dan <?php endif; ?>
                        dengan kata kunci <strong>"<?= htmlspecialchars($search) ?>"</strong>
                    <?php endif; ?>
                    <a href="berita.php" class="float-end" style="color: var(--tni-red);">Reset Filter <i class="fas fa-times ms-1"></i></a>
                </div>
                <?php endif; ?>
                
                <?php if(mysqli_num_rows($berita) > 0): ?>
                <!-- Grid Berita -->
                <div class="row g-4">
                    <?php while($row = mysqli_fetch_assoc($berita)): 
                        $timestamp = strtotime($row['tanggal']);
                        $tgl_formatted = tgl_indonesia($row['tanggal']);
                        $waktu = date("H:i", $timestamp);
                        
                        // Tentukan gambar
                        $gambar = '';
                        if(!empty($row['gambar']) && file_exists("uploads/berita/" . $row['gambar'])) {
                            $gambar = "uploads/berita/" . $row['gambar'];
                        } else {
                            $gambar = "https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80";
                        }
                    ?>
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="news-card">
                            <div class="news-image" style="background-image: url('<?= $gambar ?>')">
                                <span class="news-category"><?= htmlspecialchars($row['kategori'] ?? 'Umum') ?></span>
                            </div>
                            <div class="news-content">
                                <div class="news-date">
                                    <i class="far fa-calendar-alt"></i> <?= $tgl_formatted ?> - <?= $waktu ?> WIB
                                </div>
                                <h3 class="news-title">
                                    <a href="detail_berita.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['judul']) ?></a>
                                </h3>
                                <p class="news-excerpt"><?= htmlspecialchars(substr(strip_tags($row['isi']), 0, 120)) ?>...</p>
                                <div class="news-meta">
                                    <span class="news-author">
                                        <i class="fas fa-user"></i> <?= htmlspecialchars($row['penulis'] ?? 'Humas KODIM') ?>
                                    </span>
                                    <span class="news-views">
                                        <i class="fas fa-eye"></i> <?= $row['views'] ?? 0 ?>
                                    </span>
                                    <a href="detail_berita.php?id=<?= $row['id'] ?>" class="btn-read">
                                        Baca <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page-1 ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>" tabindex="-1">Sebelumnya</a>
                        </li>
                        
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page+1 ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">Selanjutnya</a>
                        </li>
                    </ul>
                </nav>
                
                <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h4>Belum Ada Berita</h4>
                    <p>Belum ada berita yang dipublikasikan. Silakan kunjungi kembali nanti.</p>
                    <?php if($kategori_filter || $search): ?>
                    <a href="berita.php" class="btn btn-hero mt-3" style="background: var(--tni-green); color: white; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none;">
                        <i class="fas fa-undo me-2"></i>Reset Filter
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- SIDEBAR (KANAN) -->
            <div class="col-lg-4">
                <!-- Widget Kategori -->
                <div class="sidebar-widget" data-aos="fade-left">
                    <h4 class="widget-title">
                        <i class="fas fa-tags"></i> Kategori
                    </h4>
                    <ul class="category-list">
                        <li class="category-item">
                            <a href="berita.php" class="category-link <?= !$kategori_filter ? 'active' : '' ?>">
                                <span>Semua Berita</span>
                                <span class="category-count"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM berita WHERE status='publish'")) ?></span>
                            </a>
                        </li>
                        <?php 
                        mysqli_data_seek($kategori_all, 0);
                        while($kat = mysqli_fetch_assoc($kategori_all)): 
                            $count_kat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE kategori='{$kat['nama_kategori']}' AND status='publish'"));
                        ?>
                        <li class="category-item">
                            <a href="?kategori=<?= urlencode($kat['nama_kategori']) ?>" class="category-link <?= ($kategori_filter == $kat['nama_kategori']) ? 'active' : '' ?>">
                                <span><?= $kat['nama_kategori'] ?></span>
                                <span class="category-count"><?= $count_kat['total'] ?></span>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                
                <!-- Widget Berita Populer -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="100">
                    <h4 class="widget-title">
                        <i class="fas fa-fire"></i> Berita Populer
                    </h4>
                    <?php 
                    $no = 1;
                    while($pop = mysqli_fetch_assoc($berita_populer)): 
                    ?>
                    <div class="popular-item">
                        <div class="popular-number"><?= $no++ ?></div>
                        <div class="popular-content">
                            <div class="popular-title">
                                <a href="detail_berita.php?id=<?= $pop['id'] ?>"><?= htmlspecialchars($pop['judul']) ?></a>
                            </div>
                            <div class="popular-views">
                                <i class="fas fa-eye"></i> <?= $pop['views'] ?? 0 ?> views
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Widget Arsip -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="200">
                    <h4 class="widget-title">
                        <i class="fas fa-archive"></i> Arsip Berita
                    </h4>
                    <ul class="archive-list">
                        <?php while($ars = mysqli_fetch_assoc($arsip)): ?>
                        <li class="archive-item">
                            <a href="?bulan=<?= $ars['bulan'] ?>" class="archive-link">
                                <span><i class="far fa-calendar-alt me-2"></i><?= $ars['nama_bulan'] ?></span>
                                <span class="badge bg-secondary"><?= $ars['total'] ?></span>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                
                <!-- Widget Info -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="300">
                    <h4 class="widget-title">
                        <i class="fas fa-info-circle"></i> Info Penting
                    </h4>
                    <div class="text-center">
                        <img src="assets/images/tugas.png" alt="Logo KODIM" style="height: 80px; margin-bottom: 1rem;">
                        <h5>KODIM 0403/OKU</h5>
                        <p class="small text-muted">Komando Distrik Militer 0403 Ogan Komering Ulu</p>
                        <hr>
                        <p class="mb-1"><i class="fas fa-phone me-2" style="color: var(--tni-gold);"></i> (0735) 321456</p>
                        <p class="mb-1"><i class="fas fa-envelope me-2" style="color: var(--tni-gold);"></i> info@kodim0403oku.mil.id</p>
                        <p><i class="fas fa-map-marker-alt me-2" style="color: var(--tni-gold);"></i> Baturaja, OKU</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5>KODIM 0403/OKU</h5>
                <p>Website Resmi Komando Distrik Militer 0403 Ogan Komering Ulu yang menyajikan informasi terpercaya tentang kegiatan, program, dan pengabdian TNI untuk masyarakat OKU.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5>Kontak Kami</h5>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt me-2" style="color: var(--tni-gold);"></i> Jalan Lintas Ahmad Yani KM 6.5, Kelurahan Kemelak Bidung Langit, Kec. Baturaja Timur</li>
                    <li><i class="fas fa-phone me-2" style="color: var(--tni-gold);"></i> (0735) 321456</li>
                    <li><i class="fas fa-envelope me-2" style="color: var(--tni-gold);"></i> info@kodim0403oku.mil.id</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Link Cepat</h5>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fas fa-chevron-right me-2"></i>Beranda</a></li>
                    <li><a href="profil.php"><i class="fas fa-chevron-right me-2"></i>Profil</a></li>
                    <li><a href="struktur.php"><i class="fas fa-chevron-right me-2"></i>Struktur Organisasi</a></li>
                    <li><a href="berita.php"><i class="fas fa-chevron-right me-2"></i>Berita</a></li>
                    <li><a href="galeri.php"><i class="fas fa-chevron-right me-2"></i>Galeri</a></li>
                    <li><a href="laporan.php"><i class="fas fa-chevron-right me-2"></i>Laporan Masyarakat</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="mb-0">Copyright © 2009 - <?= date("Y"); ?> by KODIM 0403/OKU | Development & Design by Digital Kreasi</p>
        </div>
    </div>
</footer>

<!-- BACK TO TOP BUTTON -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    // Hide loading animation
    window.addEventListener('load', function() {
        document.getElementById('loading').classList.add('hide');
        setTimeout(function() {
            document.getElementById('loading').style.display = 'none';
        }, 500);
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        const backToTop = document.getElementById('backToTop');
        
        if (window.scrollY > 100) {
            navbar.classList.add('sticky');
            backToTop.classList.add('show');
        } else {
            navbar.classList.remove('sticky');
            backToTop.classList.remove('show');
        }
    });

    // Back to top
    document.getElementById('backToTop').addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
</body>
</html>