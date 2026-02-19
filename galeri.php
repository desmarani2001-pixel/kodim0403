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
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter kategori
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// Query where clause
$where = "WHERE 1=1";
if($kategori_filter) {
    $where .= " AND kategori='$kategori_filter'";
}

// Hitung total galeri
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data galeri
$query = "SELECT * FROM galeri $where ORDER BY tanggal DESC LIMIT $offset, $limit";
$galeri = mysqli_query($conn, $query);

// Ambil semua kategori untuk filter
$kategori_list = mysqli_query($conn, "SELECT DISTINCT kategori FROM galeri WHERE kategori IS NOT NULL ORDER BY kategori ASC");

// Ambil data Dandim dan Kasdim untuk sidebar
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

// Untuk lightbox
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Lightbox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    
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

        /* FILTER BUTTONS */
        .filter-section {
            margin-bottom: 2rem;
        }
        
        .filter-btn {
            background: white;
            border: 2px solid var(--tni-green);
            color: var(--tni-dark);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .filter-btn:hover {
            background: var(--tni-green);
            color: white;
            transform: translateY(-2px);
        }
        
        .filter-btn.active {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
        }
        
        .filter-btn i {
            margin-right: 5px;
        }

        /* GALLERY CARD */
        .gallery-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s;
            height: 100%;
            border: 1px solid rgba(0,103,71,0.1);
            position: relative;
            cursor: pointer;
        }
        
        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        
        .gallery-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }
        
        .gallery-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gallery-card:hover .gallery-image::after {
            opacity: 1;
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 2;
        }
        
        .gallery-card:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-zoom {
            width: 50px;
            height: 50px;
            background: rgba(255,215,0,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--tni-dark);
            font-size: 1.5rem;
            transform: scale(0.8);
            transition: transform 0.3s;
        }
        
        .gallery-card:hover .gallery-zoom {
            transform: scale(1);
        }
        
        .gallery-type {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--tni-red);
            color: white;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 3;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        
        .gallery-type i {
            margin-right: 5px;
        }
        
        .gallery-content {
            padding: 1.5rem;
        }
        
        .gallery-date {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .gallery-date i {
            margin-right: 5px;
            color: var(--tni-gold);
        }
        
        .gallery-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.4;
            color: var(--tni-dark);
        }
        
        .gallery-category {
            display: inline-block;
            background: rgba(0,103,71,0.1);
            color: var(--tni-green);
            padding: 0.2rem 1rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .gallery-category i {
            margin-right: 5px;
        }

        /* VIDEO CARD */
        .video-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s;
            height: 100%;
            border: 1px solid rgba(0,103,71,0.1);
        }
        
        .video-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        
        .video-thumbnail {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }
        
        .video-thumbnail::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
        }
        
        .video-play {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: var(--tni-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            z-index: 3;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: all 0.3s;
        }
        
        .video-card:hover .video-play {
            background: var(--tni-gold);
            color: var(--tni-dark);
            transform: translate(-50%, -50%) scale(1.1);
        }
        
        .video-content {
            padding: 1.5rem;
        }
        
        .video-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .video-title a {
            color: var(--tni-dark);
            text-decoration: none;
        }
        
        .video-title a:hover {
            color: var(--tni-red);
        }

        /* STATISTIK GALLERY */
        .stat-gallery {
            background: linear-gradient(135deg, var(--tni-green), #004d35);
            color: white;
            padding: 2rem;
            border-radius: 30px;
            margin-bottom: 2rem;
            box-shadow: 0 15px 35px rgba(0,103,71,0.2);
        }
        
        .stat-gallery h4 {
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-item i {
            font-size: 2.5rem;
            color: var(--tni-gold);
            margin-bottom: 0.5rem;
        }
        
        .stat-item .number {
            font-size: 1.8rem;
            font-weight: 800;
            display: block;
        }
        
        .stat-item .label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* SIDEBAR CARDS */
        .profile-card {
            background: white;
            border-radius: 30px;
            padding: 2rem 1.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            margin-bottom: 2rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .profile-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0,103,71,0.1) 0%, transparent 70%);
            border-radius: 50%;
            transition: all 0.5s;
        }
        .profile-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 50px rgba(0,103,71,0.15);
        }
        .profile-card:hover::before {
            transform: scale(1.5);
        }
        .profile-image {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3.5rem;
            margin: 0 auto 1.5rem;
            border: 4px solid var(--tni-gold);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        .profile-card:hover .profile-image {
            transform: scale(1.05) rotate(5deg);
        }
        .pangdam-name {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--tni-dark);
            line-height: 1.3;
            margin-bottom: 0.3rem;
        }
        .pangdam-title {
            color: var(--tni-red);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .btn-profile {
            background: linear-gradient(135deg, var(--tni-red), #d43f3f);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
        }
        .btn-profile:hover {
            background: linear-gradient(135deg, #d43f3f, var(--tni-red));
            transform: scale(1.02);
            color: white;
        }

        /* LINK GRID */
        .link-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.8rem;
        }
        .link-item {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 1rem 0.5rem;
            border-radius: 20px;
            text-align: center;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--tni-dark);
            text-decoration: none;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .link-item:hover {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,103,71,0.3);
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
                <li class="nav-item"><a class="nav-link" href="berita.php">BERITA</a></li>
                <li class="nav-item"><a class="nav-link active" href="galeri.php">GALERI</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">LAPORAN</a></li>
                <li class="nav-item"><a class="nav-link" href="kontak.php">KONTAK</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title" data-aos="fade-up">GALERI KEGIATAN</h1>
        <p class="page-breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php">Beranda</a> / <strong>Galeri</strong>
        </p>
    </div>
</section>

<!-- STATISTIK GALLERY -->
<div class="container">
    <div class="stat-gallery" data-aos="fade-up">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="stat-item">
                    <i class="fas fa-camera"></i>
                    <span class="number"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM galeri WHERE tipe='foto'")); ?></span>
                    <span class="label">Foto</span>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="stat-item">
                    <i class="fas fa-video"></i>
                    <span class="number"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM galeri WHERE tipe='video'")); ?></span>
                    <span class="label">Video</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="number"><?= date('Y') ?></span>
                    <span class="label">Tahun Aktif</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER SECTION -->
<div class="container">
    <div class="filter-section" data-aos="fade-up">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <a href="galeri.php" class="filter-btn <?= !$kategori_filter ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> Semua
                </a>
                <?php while($kat = mysqli_fetch_assoc($kategori_list)): ?>
                <a href="?kategori=<?= urlencode($kat['kategori']) ?>" class="filter-btn <?= ($kategori_filter == $kat['kategori']) ? 'active' : '' ?>">
                    <i class="fas fa-tag"></i> <?= htmlspecialchars($kat['kategori']) ?>
                </a>
                <?php endwhile; ?>
            </div>
            <div>
                <span class="text-muted">
                    <i class="fas fa-images me-2"></i>Menampilkan <?= min($limit, $total_data) ?> dari <?= $total_data ?> galeri
                </span>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<section class="py-4">
    <div class="container">
        <?php if(mysqli_num_rows($galeri) > 0): ?>
        <!-- Grid Galeri -->
        <div class="row g-4">
            <?php while($item = mysqli_fetch_assoc($galeri)): 
                $timestamp = strtotime($item['tanggal']);
                $tgl_formatted = tgl_indonesia($item['tanggal']);
                
                // Tentukan path file
                $file_path = "uploads/galeri/" . $item['file'];
                if(!file_exists($file_path)) {
                    $file_path = "assets/images/default-image.jpg";
                }
            ?>
            <div class="col-md-4 col-sm-6" data-aos="fade-up">
                <?php if($item['tipe'] == 'foto'): ?>
                <!-- Foto Card -->
                <a href="<?= $file_path ?>" data-lightbox="gallery" data-title="<?= htmlspecialchars($item['judul']) ?>" class="text-decoration-none">
                    <div class="gallery-card">
                        <div class="gallery-image" style="background-image: url('<?= $file_path ?>')">
                            <span class="gallery-type"><i class="fas fa-camera"></i> Foto</span>
                            <div class="gallery-overlay">
                                <div class="gallery-zoom">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            </div>
                        </div>
                        <div class="gallery-content">
                            <div class="gallery-date">
                                <i class="far fa-calendar-alt"></i> <?= $tgl_formatted ?>
                            </div>
                            <h3 class="gallery-title"><?= htmlspecialchars($item['judul']) ?></h3>
                            <span class="gallery-category">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($item['kategori'] ?? 'Umum') ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php else: ?>
                <!-- Video Card -->
                <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal<?= $item['id'] ?>" style="cursor: pointer;">
                    <div class="video-thumbnail" style="background-image: url('<?= $file_path ?>')">
                        <span class="gallery-type"><i class="fas fa-video"></i> Video</span>
                        <div class="video-play">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="video-content">
                        <div class="gallery-date">
                            <i class="far fa-calendar-alt"></i> <?= $tgl_formatted ?>
                        </div>
                        <h3 class="video-title"><?= htmlspecialchars($item['judul']) ?></h3>
                        <span class="gallery-category">
                            <i class="fas fa-tag"></i> <?= htmlspecialchars($item['kategori'] ?? 'Umum') ?>
                        </span>
                    </div>
                </div>

                <!-- Modal Video -->
                <div class="modal fade" id="videoModal<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title"><?= htmlspecialchars($item['judul']) ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <?php
                                    // Cek apakah video dari YouTube
                                    if(strpos($item['file'], 'youtube.com') !== false || strpos($item['file'], 'youtu.be') !== false) {
                                        // Ambil ID YouTube
                                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $item['file'], $matches);
                                        $youtube_id = $matches[1] ?? '';
                                        if($youtube_id) {
                                            echo '<iframe src="https://www.youtube.com/embed/'.$youtube_id.'" allowfullscreen></iframe>';
                                        }
                                    } else {
                                        // Video lokal
                                        echo '<video src="uploads/galeri/'.$item['file'].'" controls class="w-100"></video>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <p class="text-muted mb-0"><i class="fas fa-calendar-alt me-2"></i><?= $tgl_formatted ?></p>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page-1 ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?>" tabindex="-1">Sebelumnya</a>
                </li>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page+1 ?><?= $kategori_filter ? '&kategori='.urlencode($kategori_filter) : '' ?>">Selanjutnya</a>
                </li>
            </ul>
        </nav>

        <?php else: ?>
        <!-- Empty State -->
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <h4>Belum Ada Galeri</h4>
            <p>Belum ada foto atau video yang dipublikasikan. Silakan kunjungi kembali nanti.</p>
            <?php if($kategori_filter): ?>
            <a href="galeri.php" class="btn btn-hero mt-3" style="background: var(--tni-green); color: white; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none;">
                <i class="fas fa-undo me-2"></i>Reset Filter
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- SIDEBAR SECTION (Profil Kasdim, Tautan, Pengumuman) -->
<div class="container py-4">
    <div class="row">
        <div class="col-lg-12">
            <div class="row g-4">
                <!-- Profil Kasdim -->
                <div class="col-md-4">
                    <div class="profile-card" data-aos="fade-up">
                        <div class="profile-image">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="text-center">
                            <div class="pangdam-name"><?= $kasdim['nama'] ?></div>
                            <div class="pangdam-title">KEPALA STAF KODIM 0403/OKU</div>
                            <p class="small text-muted mt-2"><?= $kasdim['pangkat'] ?></p>
                            <hr class="my-3">
                            <a href="struktur.php" class="btn-profile">
                                <i class="fas fa-sitemap me-2"></i>LIHAT STRUKTUR
                            </a>
                        </div>
                    </div>
                </div>

                <!-- TAUTAN PENTING -->
                <div class="col-md-4">
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
                        <h5 class="mb-4"><i class="fas fa-link me-2" style="color: var(--tni-red);"></i>TAUTAN PENTING</h5>
                        <div class="link-grid">
                            <a href="#" class="link-item"><i class="fas fa-shield-alt me-2"></i>TNI AD</a>
                            <a href="#" class="link-item"><i class="fas fa-anchor me-2"></i>TNI AL</a>
                            <a href="#" class="link-item"><i class="fas fa-fighter-jet me-2"></i>TNI AU</a>
                            <a href="#" class="link-item"><i class="fas fa-gavel me-2"></i>Hukum</a>
                            <a href="#" class="link-item"><i class="fas fa-hand-holding-heart me-2"></i>Bakti TNI</a>
                            <a href="#" class="link-item"><i class="fas fa-download me-2"></i>Publikasi</a>
                            <a href="#" class="link-item"><i class="fas fa-calendar-alt me-2"></i>Agenda</a>
                            <a href="#" class="link-item"><i class="fas fa-images me-2"></i>Galeri</a>
                        </div>
                    </div>
                </div>

                <!-- PENGUMUMAN -->
                <div class="col-md-4">
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="200">
                        <h5 class="mb-4"><i class="fas fa-bullhorn me-2" style="color: var(--tni-red);"></i>PENGUMUMAN</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Rekrutmen Bintara PK TNI AD TA 2026</strong>
                                <br><small class="text-muted">Pendaftaran: 1 Mar - 30 Apr 2026</small>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>TMMD ke-127 Resmi Dibuka</strong>
                                <br><small class="text-muted">Lokasi: Kab. Banyuasin</small>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>Pemeriksaan Kesehatan Calon Tamtama</strong>
                                <br><small class="text-muted">Tanggal: 12-15 Februari 2026</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
<!-- Lightbox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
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

    // Lightbox options
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'albumLabel': 'Gambar %1 dari %2'
    });
</script>
</body>
</html>