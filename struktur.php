<?php include "config/koneksi.php"; 

// Ambil data Dandim
$query_dandim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Komandan%' OR jabatan LIKE '%Dandim%' LIMIT 1");
$dandim = mysqli_fetch_assoc($query_dandim);

// Ambil data Kasdim
$query_kasdim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Kepala Staf%' OR jabatan LIKE '%Kasdim%' LIMIT 1");
$kasdim = mysqli_fetch_assoc($query_kasdim);

// Ambil data Pasi
$query_pasi = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Pasi%' ORDER BY urutan ASC");
$pasi = mysqli_fetch_all($query_pasi, MYSQLI_ASSOC);

// Ambil data Danramil
$query_danramil = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Danramil%' ORDER BY urutan ASC");
$danramil = mysqli_fetch_all($query_danramil, MYSQLI_ASSOC);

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

// Data Pasi default jika kosong
if(empty($pasi)) {
    $pasi = [
        ['nama' => 'Kapten Inf Bambang', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Pasi Intel', 'nip' => '11030041234501'],
        ['nama' => 'Kapten Inf Eko', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Pasi Ops', 'nip' => '11030041234502'],
        ['nama' => 'Kapten Inf Faisal', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Pasi Pers', 'nip' => '11030041234503'],
        ['nama' => 'Kapten Ckm Gunawan', 'pangkat' => 'Kapten Ckm', 'jabatan' => 'Pasi Log', 'nip' => '11030041234504'],
        ['nama' => 'Kapten Inf Hadi', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Pasi Ter', 'nip' => '11030041234505'],
        ['nama' => 'Kapten Chk Indra', 'pangkat' => 'Kapten Chk', 'jabatan' => 'Pasi Hukum', 'nip' => '11030041234506']
    ];
}

// Data Danramil default jika kosong
if(empty($danramil)) {
    $danramil = [
        ['nama' => 'Kapten Inf Joko', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-01', 'nip' => '11030041234511'],
        ['nama' => 'Kapten Inf Kurniawan', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-02', 'nip' => '11030041234512'],
        ['nama' => 'Kapten Inf Luki', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-03', 'nip' => '11030041234513'],
        ['nama' => 'Kapten Inf M. Rizki', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-03', 'nip' => '11030041234514'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-04', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-05', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-06', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-07', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-08', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-09', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-10', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-11', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-12', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-13', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-14', 'nip' => '11030041234515'],
        ['nama' => 'Kapten Inf Nanda', 'pangkat' => 'Kapten Inf', 'jabatan' => 'Danramil 403-15', 'nip' => '11030041234515'],
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - KODIM 0403/OKU</title>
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

        /* ORGANIZATION CHART */
        .org-chart {
            padding: 2rem 0;
        }
        
        .org-level {
            margin-bottom: 3rem;
        }
        
        .level-title {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .level-title h3 {
            display: inline-block;
            background: var(--tni-gold);
            color: var(--tni-dark);
            padding: 0.5rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        /* ORG CARD */
        .org-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid rgba(0,103,71,0.1);
            position: relative;
        }
        
        .org-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 45px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        
        .org-card.pimpinan {
            border: 2px solid var(--tni-gold);
        }
        
        .org-header {
            background: linear-gradient(135deg, var(--tni-green), #008755);
            color: white;
            padding: 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .org-header::after {
            content: '⚔️';
            position: absolute;
            bottom: -10px;
            right: -10px;
            font-size: 60px;
            opacity: 0.1;
            transform: rotate(15deg);
        }
        
        .org-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            border: 3px solid var(--tni-gold);
            font-size: 3rem;
            color: white;
        }
        
        .org-body {
            padding: 1.5rem;
            text-align: center;
        }
        
        .org-name {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--tni-dark);
            margin-bottom: 0.3rem;
        }
        
        .org-pangkat {
            color: var(--tni-red);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .org-jabatan {
            background: #f8f9fa;
            padding: 0.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--tni-green);
            margin-bottom: 0.5rem;
        }
        
        .org-nip {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        /* TREE VIEW */
        .tree {
            position: relative;
            padding: 20px 0;
        }
        
        .tree ul {
            padding-top: 20px;
            position: relative;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            list-style: none;
        }
        
        .tree li {
            float: left;
            text-align: center;
            list-style-type: none;
            position: relative;
            padding: 20px 10px 0 10px;
            min-width: 200px;
        }
        
        .tree li::before, .tree li::after {
            content: '';
            position: absolute;
            top: 0;
            right: 50%;
            border-top: 2px solid var(--tni-gold);
            width: 50%;
            height: 20px;
        }
        
        .tree li::after {
            right: auto;
            left: 50%;
            border-left: 2px solid var(--tni-gold);
        }
        
        .tree li:only-child::after, .tree li:only-child::before {
            display: none;
        }
        
        .tree li:first-child::before, .tree li:last-child::after {
            border: 0 none;
        }
        
        .tree li:last-child::before {
            border-right: 2px solid var(--tni-gold);
            border-radius: 0 5px 0 0;
        }
        
        .tree li:first-child::after {
            border-radius: 5px 0 0 0;
        }
        
        .tree ul ul::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            border-left: 2px solid var(--tni-gold);
            width: 0;
            height: 20px;
        }
        
        .tree li a {
            border: 2px solid var(--tni-green);
            padding: 15px;
            text-decoration: none;
            color: var(--tni-dark);
            background: white;
            border-radius: 15px;
            display: inline-block;
            min-width: 180px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .tree li a:hover {
            background: var(--tni-green);
            color: white;
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,103,71,0.3);
            border-color: var(--tni-gold);
        }
        
        .tree li a strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .tree li a small {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        /* DOWNLOAD BUTTON */
        .download-section {
            text-align: center;
            margin: 3rem 0;
        }
        
        .btn-download {
            background: linear-gradient(135deg, var(--tni-red), #d43f3f);
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(178,34,52,0.3);
        }
        
        .btn-download:hover {
            background: linear-gradient(135deg, #d43f3f, var(--tni-red));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(178,34,52,0.4);
            color: white;
        }

        /* HIERARKI LIST */
        .hierarchy-list {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin: 2rem 0;
        }
        
        .hierarchy-title {
            color: var(--tni-green);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .hierarchy-tree {
            list-style: none;
            padding-left: 0;
        }
        
        .hierarchy-tree li {
            margin-bottom: 0.8rem;
            position: relative;
            padding-left: 25px;
        }
        
        .hierarchy-tree li::before {
            content: '└─';
            position: absolute;
            left: 0;
            color: var(--tni-gold);
            font-weight: bold;
        }
        
        .hierarchy-tree .level-1 {
            font-weight: 700;
            color: var(--tni-dark);
            font-size: 1.2rem;
        }
        
        .hierarchy-tree .level-2 {
            margin-left: 30px;
        }
        
        .hierarchy-tree .level-3 {
            margin-left: 60px;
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
            <?= strftime("%A, %d %B %Y"); ?> 
            <span class="ms-2">| 09:29 WIB</span>
        </div>
        <div>
            <a href="#"><i class="fas fa-search me-1"></i> Cari</a>
            <a href="#"><i class="fas fa-sitemap me-1"></i> Peta Situs</a>
            <a href="#"><i class="fas fa-envelope me-1"></i> Kontak</a>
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
                <li class="nav-item"><a class="nav-link active" href="struktur.php">STRUKTUR</a></li>
                <li class="nav-item"><a class="nav-link" href="berita.php">BERITA</a></li>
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
        <h1 class="page-title" data-aos="fade-up">Struktur Organisasi</h1>
        <p class="page-breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php">Beranda</a> / <strong>Struktur Organisasi</strong>
        </p>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="container py-4">
    <!-- FORMAT VISUAL (BAGAN) -->
    <div class="org-chart">
        <h3 class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-warning text-dark p-3">BAGAN STRUKTUR ORGANISASI KODIM 0403/OKU</span>
        </h3>
        
        <!-- Tree View -->
        <div class="tree" data-aos="zoom-in">
            <ul>
                <li>
                    <a href="#">
                        <strong>KOMANDAN KODIM 0403/OKU</strong>
                        <small><?= $dandim['nama'] ?></small>
                    </a>
                    <ul>
                        <li>
                            <a href="#">
                                <strong>KEPALA STAF</strong>
                                <small><?= $kasdim['nama'] ?></small>
                            </a>
                            <ul>
                                <li><a href="#"><strong>PASI INTEL</strong><br><small><?= $pasi[0]['nama'] ?? 'Kapten Inf Bambang' ?></small></a></li>
                                <li><a href="#"><strong>PASI OPS</strong><br><small><?= $pasi[1]['nama'] ?? 'Kapten Inf Eko' ?></small></a></li>
                                <li><a href="#"><strong>PASI PERS</strong><br><small><?= $pasi[2]['nama'] ?? 'Kapten Inf Faisal' ?></small></a></li>
                                <li><a href="#"><strong>PASI LOG</strong><br><small><?= $pasi[3]['nama'] ?? 'Kapten Ckm Gunawan' ?></small></a></li>
                                <li><a href="#"><strong>PASI TER</strong><br><small><?= $pasi[4]['nama'] ?? 'Kapten Inf Hadi' ?></small></a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#">
                                <strong>DANRAMIL</strong>
                                <small>Koramil Jajaran</small>
                            </a>
                            <ul>
                                <?php foreach($danramil as $dr): ?>
                                <li><a href="#"><strong><?= $dr['jabatan'] ?></strong><br><small><?= $dr['nama'] ?></small></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- FORMAT CARD (PIMPINAN) -->
    <div class="org-level mt-5">
        <div class="level-title" data-aos="fade-up">
            <h3>PIMPINAN KODIM 0403/OKU</h3>
        </div>
        <div class="row justify-content-center g-4">
            <div class="col-md-6 col-lg-5" data-aos="fade-right">
                <div class="org-card pimpinan">
                    <div class="org-header">
                        <div class="org-avatar">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                    <div class="org-body">
                        <div class="org-name"><?= $dandim['nama'] ?></div>
                        <div class="org-pangkat"><?= $dandim['pangkat'] ?></div>
                        <div class="org-jabatan"><?= $dandim['jabatan'] ?></div>
                        <div class="org-nip">NIP. <?= $dandim['nip'] ?? '11030041234567' ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-5" data-aos="fade-left">
                <div class="org-card">
                    <div class="org-header">
                        <div class="org-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <div class="org-body">
                        <div class="org-name"><?= $kasdim['nama'] ?></div>
                        <div class="org-pangkat"><?= $kasdim['pangkat'] ?></div>
                        <div class="org-jabatan"><?= $kasdim['jabatan'] ?></div>
                        <div class="org-nip">NIP. <?= $kasdim['nip'] ?? '11030041234568' ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FORMAT CARD (PASI) -->
    <div class="org-level mt-5">
        <div class="level-title" data-aos="fade-up">
            <h3>STAF AHLI / PASI</h3>
        </div>
        <div class="row g-4">
            <?php foreach($pasi as $index => $p): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                <div class="org-card">
                    <div class="org-header" style="background: linear-gradient(135deg, #b22234, #8b1a1a);">
                        <div class="org-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <div class="org-body">
                        <div class="org-name"><?= $p['nama'] ?></div>
                        <div class="org-pangkat"><?= $p['pangkat'] ?></div>
                        <div class="org-jabatan"><?= $p['jabatan'] ?></div>
                        <div class="org-nip">NIP. <?= $p['nip'] ?? '1103004123456' . $index ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- FORMAT CARD (DANRAMIL) -->
    <div class="org-level mt-5">
        <div class="level-title" data-aos="fade-up">
            <h3>DANRAMIL KODIM 0403/OKU</h3>
        </div>
        <div class="row g-4">
            <?php foreach($danramil as $index => $dr): ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                <div class="org-card">
                    <div class="org-header" style="background: linear-gradient(135deg, #006747, #004d35);">
                        <div class="org-avatar">
                            <i class="fas fa-flag"></i>
                        </div>
                    </div>
                    <div class="org-body">
                        <div class="org-name"><?= $dr['nama'] ?></div>
                        <div class="org-pangkat"><?= $dr['pangkat'] ?></div>
                        <div class="org-jabatan"><?= $dr['jabatan'] ?></div>
                        <div class="org-nip">NIP. <?= $dr['nip'] ?? '110300412345' . $index ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- FORMAT DAFTAR HIERARKI -->
    <div class="hierarchy-list" data-aos="fade-up">
        <h4 class="hierarchy-title">
            <i class="fas fa-sitemap" style="color: var(--tni-red);"></i>
            Hierarki Struktur Organisasi
        </h4>
        
        <ul class="hierarchy-tree">
            <li class="level-1">Komandan Kodim 0403/OKU (<?= $dandim['nama'] ?>)</li>
            <li class="level-2">└── Kepala Staf Kodim 0403/OKU (<?= $kasdim['nama'] ?>)</li>
            <li class="level-3">  ├── Inspektorat</li>
            <li class="level-3">  ├── Staf Ahli</li>
            <li class="level-3">  ├── Pasi Intel (<?= $pasi[0]['nama'] ?? 'Kapten Inf Bambang' ?>)</li>
            <li class="level-3">  ├── Pasi Ops (<?= $pasi[1]['nama'] ?? 'Kapten Inf Eko' ?>)</li>
            <li class="level-3">  ├── Pasi Pers (<?= $pasi[2]['nama'] ?? 'Kapten Inf Faisal' ?>)</li>
            <li class="level-3">  ├── Pasi Log (<?= $pasi[3]['nama'] ?? 'Kapten Ckm Gunawan' ?>)</li>
            <li class="level-3">  ├── Pasi Ter (<?= $pasi[4]['nama'] ?? 'Kapten Inf Hadi' ?>)</li>
            <li class="level-3">  ├── Pasi Hukum (<?= $pasi[5]['nama'] ?? 'Kapten Chk Indra' ?>)</li>
            <li class="level-3">  └── Danramil Jajaran</li>
            <?php foreach($danramil as $dr): ?>
            <li class="level-3">    └── <?= $dr['jabatan'] ?> (<?= $dr['nama'] ?>)</li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <!-- DOWNLOAD BUTTON -->
    <div class="download-section" data-aos="zoom-in">
        <a href="#" class="btn-download" onclick="alert('File struktur organisasi akan diunduh dalam format PDF')">
            <i class="fas fa-file-pdf me-2"></i>
            Download Struktur Organisasi (PDF)
        </a>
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
                    <li><i class="fas fa-map-marker-alt me-2" style="color: var(--tni-gold);"></i> Jalan Lintas Ahmad Yani KM 6.5 Kelurahan Kemelak Bidung Langit Kec.Baturaja Timur</li>
                    <li><i class="fas fa-phone me-2" style="color: var(--tni-gold);"></i> (0711) 123456</li>
                    <li><i class="fas fa-fax me-2" style="color: var(--tni-gold);"></i> (0711) 123457</li>
                    <li><i class="fas fa-envelope me-2" style="color: var(--tni-gold);"></i> humas@kodim0403oku.mil.id</li>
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