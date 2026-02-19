<?php include "config/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TNI Mil ID - Website Resmi TNI</title>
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
        }
        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        .navbar-brand {
            position: relative;
            overflow: hidden;
        }
        .navbar-brand img {
            height: 60px;
            width: auto;
            transition: transform 0.3s;
        }
        .navbar-brand:hover img {
            transform: scale(1.05);
        }
        .brand-text {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--tni-green);
            line-height: 1.2;
            position: relative;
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

        /* HERO BANNER MODERN */
        .hero-banner {
            background: linear-gradient(135deg, #0b2b1e 0%, #1f4a2c 100%);
            color: white;
            padding: 4rem 0;
            border-bottom: 4px solid var(--tni-red);
            position: relative;
            overflow: hidden;
        }
        .hero-banner::before {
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
        .hero-banner::after {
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
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInLeft 1s;
        }
        .hero-sub {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            animation: fadeInLeft 1s 0.2s backwards;
        }
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(5px);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255,255,255,0.2);
            animation: fadeInUp 1s;
        }
        .hero-image-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            transform: perspective(1000px) rotateY(-5deg);
            transition: transform 0.5s;
            animation: fadeInRight 1s;
        }
        .hero-image-card:hover {
            transform: perspective(1000px) rotateY(0deg);
        }
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: perspective(1000px) rotateY(15deg) translateX(30px);
            }
            to {
                opacity: 1;
                transform: perspective(1000px) rotateY(-5deg) translateX(0);
            }
        }
        .hero-image-card i {
            font-size: 6rem;
            margin-bottom: 1rem;
            color: var(--tni-gold);
            text-shadow: 0 0 20px rgba(255,215,0,0.5);
        }
        .btn-hero {
            background: var(--tni-gold);
            color: var(--tni-dark);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
            margin-right: 10px;
        }
        .btn-hero:hover {
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255,215,0,0.4);
        }
        .btn-hero-outline {
            background: transparent;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 700;
            border: 2px solid white;
            transition: all 0.3s;
        }
        .btn-hero-outline:hover {
            background: white;
            color: var(--tni-dark);
            transform: translateY(-3px);
        }

        /* BERITA CARD MODERN */
        .main-news-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            border: 1px solid rgba(0,103,71,0.1);
            position: relative;
        }
        .main-news-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 45px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        .news-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }
        .news-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);
        }
        .news-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--tni-red);
            color: white;
            padding: 5px 20px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        .news-date-badge {
            background: linear-gradient(135deg, var(--tni-green), #008755);
            color: white;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0,103,71,0.3);
        }
        .news-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.4;
            color: var(--tni-dark);
        }
        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e9ecef;
            padding-top: 1rem;
            margin-top: 1rem;
        }
        .btn-read {
            background: transparent;
            color: var(--tni-red);
            border: 2px solid var(--tni-red);
            padding: 0.4rem 1.5rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-read:hover {
            background: var(--tni-red);
            color: white;
            transform: scale(1.05);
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
        .link-item::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(0,103,71,0.3) 0%, transparent 70%);
            border-radius: 50%;
            transition: all 0.5s;
        }
        .link-item:hover {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,103,71,0.3);
        }
        .link-item:hover::before {
            width: 200px;
            height: 200px;
        }
        .link-item i {
            margin-right: 5px;
            transition: all 0.3s;
        }
        .link-item:hover i {
            transform: scale(1.2);
        }

        /* SECTION TITLE */
        .section-title {
            position: relative;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
            font-size: 2rem;
            font-weight: 800;
            color: var(--tni-dark);
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--tni-red), var(--tni-gold));
            border-radius: 2px;
        }
        .section-title i {
            color: var(--tni-red);
            margin-right: 10px;
        }

        /* STATISTIK CARD */
        .stat-card {
            background: linear-gradient(135deg, white, #f8f9fa);
            border-radius: 30px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            transition: all 0.3s;
            margin-bottom: 1.5rem;
        }
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 45px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        .stat-icon {
            font-size: 3rem;
            color: var(--tni-green);
            margin-bottom: 1rem;
            background: rgba(0,103,71,0.1);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            transition: all 0.3s;
        }
        .stat-card:hover .stat-icon {
            background: var(--tni-green);
            color: white;
            transform: rotate(360deg);
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--tni-dark);
            line-height: 1.2;
        }
        .stat-label {
            font-size: 1rem;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ANNOUNCEMENT BANNER */
        .announcement-banner {
            background: linear-gradient(135deg, var(--tni-green), #004d35);
            color: white;
            padding: 3rem;
            border-radius: 40px;
            position: relative;
            overflow: hidden;
            margin: 3rem 0;
            box-shadow: 0 25px 45px rgba(0,103,71,0.3);
        }
        .announcement-banner::before {
            content: '📢';
            position: absolute;
            right: -50px;
            top: -50px;
            font-size: 250px;
            opacity: 0.1;
            transform: rotate(15deg);
        }
        .announcement-banner::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255,255,255,0.05) 20px, rgba(255,255,255,0.05) 40px);
        }
        .announcement-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        .announcement-text {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
        }
        .btn-announcement {
            background: var(--tni-gold);
            color: var(--tni-dark);
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            position: relative;
            z-index: 2;
        }
        .btn-announcement:hover {
            background: white;
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* FOOTER MODERN */
        .footer {
            background: linear-gradient(135deg, var(--tni-dark) 0%, #0f1a2c 100%);
            color: #adb5bd;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            border-top: 5px solid var(--tni-red);
            position: relative;
            overflow: hidden;
        }
        .footer::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
            border-radius: 50%;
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
            <?php
            // Set timezone ke WIB
            date_default_timezone_set('Asia/Jakarta');
            
            // Array hari dalam bahasa Indonesia
            $hari_indonesia = array(
                'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
            );
            
            // Array bulan dalam bahasa Indonesia
            $bulan_indonesia = array(
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            );
            
            // Ambil hari, tanggal, bulan, tahun
            $hari = $hari_indonesia[date('w')];
            $tanggal = date('j');
            $bulan = $bulan_indonesia[date('n')];
            $tahun = date('Y');
            
            // Ambil jam
            $jam = date('H:i:s');
            
            echo $hari . ', ' . $tanggal . ' ' . $bulan . ' ' . $tahun;
            ?> 
            <span class="ms-2">| <?= $jam ?> WIB</span>
        </div>
        
        <div class="nav-links">
            <a href="pencarian.php" class="me-3"><i class="fas fa-search me-1"></i> Cari</a>
            <a href="peta_situs.php" class="me-3"><i class="fas fa-sitemap me-1"></i> Peta Situs</a>
            <a href="kontak.php"><i class="fas fa-envelope me-1"></i> Kontak</a>
        </div>
    </div>
</div>

<!-- NAVBAR UTAMA -->
<nav class="navbar navbar-main navbar-expand-lg" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
           <!-- KONTAINER 3 LOGO -->
<div class="logo-container">
    <!-- Logo GARUDA -->
    <div class="logo-item">
        <img src="assets/images/tugas.png" alt="Garuda" class="logo-garuda">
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
                <li class="nav-item"><a class="nav-link active" href="index.php">BERANDA</a></li>
                <li class="nav-item"><a class="nav-link" href="profil.php">PROFIL</a></li>
                <li class="nav-item"><a class="nav-link" href="struktur.php">STRUKTUR</a></li>
                <li class="nav-item"><a class="nav-link" href="berita.php">BERITA</a></li>
                <li class="nav-item"><a class="nav-link" href="galeri.php">GALERI</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">LAPORAN</a></li>
                <li class="nav-item"><a class="nav-link" href="kontak.php">KONTAK</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO BANNER -->
<section class="hero-banner">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-shield-alt me-2"></i>KOMANDAN KODIM 0403/OKU
                </div>
                <h1 class="hero-title">LETNAN KOLONEL ARH YUSUF WINARNO S.I.P M.HAN </h1>
                <p class="hero-sub">"Bersama Rakyat, TNI Kuat. Sinergi untuk Indonesia Maju"</p>
                <div class="mt-4">
                    <a href="#" class="btn btn-hero"><i class="fas fa-scroll me-2"></i>Profil Lengkap</a>
                    <a href="#" class="btn btn-hero-outline"><i class="fas fa-newspaper me-2"></i>Sambutan</a>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="hero-image-card">
                    <i class="fas fa-user-shield"></i>
                    <h4 class="text-white mt-3">Komandan Kodim 0403/OKU</h4>
                    <p class="text-white-50 mb-0">LETNAN KOLONEL ARH YUSUF WINARNO S.I.P M.HAN</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number">870+</div>
                    <div class="stat-label">Personel</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-building"></i></div>
                    <div class="stat-number">15</div>
                    <div class="stat-label">Koramil</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-flag"></i></div>
                    <div class="stat-number">15</div>
                    <div class="stat-label">Pos Koramil</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<!-- MAIN CONTENT - Bagian Berita (yang perlu diperbaiki) -->
<div class="container py-4">
    <div class="row g-5">
        <!-- KOLOM KIRI: BERITA -->
        <div class="col-lg-8">
            <h3 class="section-title"><i class="fas fa-rss"></i>BERITA TERKINI</h3>
            
            <div class="row g-4">
                <?php
                // Query hanya berita yang statusnya publish
                $query = mysqli_query($conn, "SELECT * FROM berita WHERE status='publish' ORDER BY tanggal DESC LIMIT 6");
                
                // Cek apakah query berhasil
                if(!$query) {
                    echo "<div class='col-12'><div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div></div>";
                } else {
                    while ($data = mysqli_fetch_array($query)) {
                        $timestamp = strtotime($data['tanggal']);
                        $tgl_formatted = strftime("%A, %d %B %Y", $timestamp);
                        $waktu = date("H:i", $timestamp);
                        
                        // PERBAIKAN PALING PENTING: Menentukan path gambar yang benar
                        $gambar = '';
                        
                        // Cek apakah ada gambar di database
                        if(!empty($data['gambar'])) {
                            // Coba cek di folder uploads/berita/ (relative dari root)
                            if(file_exists("uploads/berita/" . $data['gambar'])) {
                                $gambar = "uploads/berita/" . $data['gambar'];
                            } 
                            // Coba cek di folder dengan path lengkap
                            elseif(file_exists("../uploads/berita/" . $data['gambar'])) {
                                $gambar = "../uploads/berita/" . $data['gambar'];
                            }
                            // Jika file tidak ditemukan, gunakan gambar default
                            else {
                                // Gunakan URL gambar default dari Unsplash
                                $gambar = "https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80";
                            }
                        } else {
                            // Jika tidak ada gambar di database, gunakan gambar default
                            $gambar = "https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80";
                        }
                        
                        // Untuk debugging (hapus setelah selesai)
                        // echo "<!-- Path gambar: " . $gambar . " -->";
                ?>
                <div class="col-md-6" data-aos="fade-up">
                    <div class="main-news-card">
                        <div class="news-image" style="background-image: url('<?= $gambar; ?>')">
                            <span class="news-category"><?= htmlspecialchars($data['kategori'] ?? 'Umum'); ?></span>
                        </div>
                        <div class="p-4">
                            <span class="news-date-badge"><i class="far fa-clock me-1"></i><?= $tgl_formatted; ?> - <?= $waktu ?> WIB</span>
                            <h4 class="news-title"><?= htmlspecialchars($data['judul']); ?></h4>
                            <p><?= htmlspecialchars(substr(strip_tags($data['isi']), 0, 100)); ?>...</p>
                            <div class="news-meta">
                                <span><i class="fas fa-user me-2"></i><?= htmlspecialchars($data['penulis'] ?? 'Humas KODIM') ?></span>
                                <a href="detail_berita.php?id=<?= $data['id']; ?>" class="btn-read">Baca <i class="fas fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                }
                ?>
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="berita.php" class="btn btn-hero" style="background: var(--tni-green); color: white;">
                    <i class="fas fa-list me-2"></i>Lihat Semua Berita
                </a>
            </div>
        </div>
        <!-- ... sisa kode sidebar ... -->
    </div>
</div>
        <!-- KOLOM KANAN: SIDEBAR -->
        <div class="col-lg-4">
            <!-- Profil Kasdim -->
            <div class="profile-card" data-aos="fade-left">
                <div class="profile-image">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="text-center">
                    <div class="pangdam-name">Mayor Inf Sariyo</div>
                    <div class="pangdam-title">KEPALA STAF KODIM 0403/OKU</div>
                    <p class="small text-muted mt-2">MAYOR INF SARIYO</p>
                    <hr class="my-3">
                    <a href="#" class="btn-profile">
                        <i class="fas fa-user me-2"></i>PROFIL KASDIM
                    </a>
                </div>
            </div>

            <!-- TAUTAN PENTING -->
            <div class="profile-card" data-aos="fade-left" data-aos-delay="100">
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

            <!-- PENGUMUMAN -->
            <div class="profile-card" data-aos="fade-left" data-aos-delay="200">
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

<!-- ANNOUNCEMENT BANNER -->
<div class="container">
    <div class="announcement-banner" data-aos="zoom-in">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="announcement-title"><i class="fas fa-bullhorn me-3"></i>Penerimaan Prajurit TNI 2026</h2>
                <p class="announcement-text">Pendaftaran Calon Bintara PK TNI AD Gelombang I Tahun Anggaran 2026 telah dibuka! Persiapkan dirimu menjadi bagian dari TNI.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#" class="btn-announcement">
                    <i class="fas fa-external-link-alt me-2"></i>Info Lengkap
                </a>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5>TNI Mil ID</h5>
                <p>Website Resmi Tentara Nasional Indonesia yang menyajikan informasi terpercaya tentang kegiatan, program, dan pengabdian TNI untuk bangsa dan negara.</p>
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
                    <li><i class="fas fa-map-marker-alt me-2" style="color: var(--tni-gold);"></i> Jalan Lintas Ahmad Yani KM 6.5 Kelurahan Kemelak Bidung Langit Kec.Baturaja Timur</li>
                    <li><i class="fas fa-phone me-2" style="color: var(--tni-gold);"></i> (0711) 123456</li>
                    <li><i class="fas fa-fax me-2" style="color: var(--tni-gold);"></i> (0711) 123457</li>
                    <li><i class="fas fa-envelope me-2" style="color: var(--tni-gold);"></i> humas@kodim0403/OKU.mil.id</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Link Cepat</h5>
                <ul class="footer-links">
                    <li><a href="profil.php"><i class="fas fa-chevron-right me-2"></i>Profil</a></li>
                    <li><a href="struktur.php"><i class="fas fa-chevron-right me-2"></i>Struktur Organisasi</a></li>
                    <li><a href="berita.php"><i class="fas fa-chevron-right me-2"></i>Berita</a></li>
                    <li><a href="galeri.php"><i class="fas fa-chevron-right me-2"></i>Galeri</a></li>
                    <li><a href="laporan.php"><i class="fas fa-chevron-right me-2"></i>Laporan Masyarakat</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="mb-0">Copyright © 2009 - <?= date("Y"); ?> by Kodam II Sriwijaya | Development & Design by Digital Kreasi | Prada Komcad Ramadon</p>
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

    // Add active class to nav links based on current page
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
</script>
</body>
</html>