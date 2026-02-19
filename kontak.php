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

// Proses kirim pesan kontak
$success = '';
$error = '';

if(isset($_POST['kirim'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $subjek = mysqli_real_escape_string($conn, $_POST['subjek']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Captcha sederhana
    $captcha_result = (int)$_POST['captcha_hasil'];
    $captcha_soal = (int)$_POST['captcha_soal'];
    
    if($captcha_result != $captcha_soal) {
        $error = 'Hasil penjumlahan captcha salah!';
    } else {
        $query = "INSERT INTO kontak_masuk (nama, email, no_hp, subjek, pesan, status, created_at) 
                  VALUES ('$nama', '$email', '$no_hp', '$subjek', '$pesan', 'belum_dibaca', NOW())";
        
        if(mysqli_query($conn, $query)){
            $success = "Pesan Anda berhasil dikirim! Kami akan segera merespon pesan Anda.";
        } else {
            $error = "Gagal mengirim pesan: " . mysqli_error($conn);
        }
    }
}

// Ambil data pengaturan
$pengaturan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));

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

// Generate captcha
$angka1 = rand(1, 10);
$angka2 = rand(1, 10);
$captcha = $angka1 + $angka2;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - KODIM 0403/OKU</title>
    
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

        /* CONTACT INFO CARDS */
        .contact-info-card {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            transition: all 0.3s;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .contact-info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 50px rgba(0,103,71,0.15);
            border-color: var(--tni-green);
        }
        
        .contact-info-card::before {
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
        
        .contact-info-card:hover::before {
            transform: scale(1.5);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
        }
        
        .contact-info-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }
        
        .contact-info-text {
            color: #6c757d;
            margin-bottom: 0.3rem;
        }
        
        .contact-info-text i {
            color: var(--tni-gold);
            width: 20px;
            margin-right: 5px;
        }

        /* MAP CARD */
        .map-card {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            margin-bottom: 2rem;
        }
        
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            border: 3px solid var(--tni-gold);
        }
        
        .map-container iframe {
            width: 100%;
            height: 400px;
            border: 0;
        }

        /* OFFICE HOURS */
        .hours-card {
            background: linear-gradient(135deg, var(--tni-green), #004d35);
            color: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,103,71,0.3);
            position: relative;
            overflow: hidden;
        }
        
        .hours-card::before {
            content: '🕐';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(15deg);
        }
        
        .hours-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
        }
        
        .hours-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            position: relative;
            z-index: 2;
        }
        
        .hours-item:last-child {
            border-bottom: none;
        }
        
        .hours-day {
            font-weight: 600;
        }
        
        .hours-time {
            color: var(--tni-gold);
        }
        
        .emergency-contact {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid var(--tni-gold);
            text-align: center;
        }
        
        .emergency-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--tni-gold);
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
        }
        
        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--tni-gold);
        }
        
        .form-title i {
            color: var(--tni-red);
            margin-right: 10px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }
        
        .form-label i {
            color: var(--tni-red);
            margin-right: 5px;
        }
        
        .required::after {
            content: " *";
            color: var(--tni-red);
            font-weight: bold;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 0.7rem 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--tni-green);
            box-shadow: 0 0 0 4px rgba(0,103,71,0.1);
            outline: none;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--tni-green), #008755);
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(0,103,71,0.3);
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, #008755, var(--tni-green));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,103,71,0.4);
            color: white;
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 10px;
        }
        
        .btn-reset:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        /* CAPTCHA */
        .captcha-box {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border: 2px solid var(--tni-gold);
            border-radius: 15px;
            padding: 1rem;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        /* ALERT */
        .alert {
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            border-left: 5px solid;
        }
        
        .alert-success {
            background: rgba(0,103,71,0.1);
            border-color: var(--tni-green);
            color: var(--tni-green);
        }
        
        .alert-danger {
            background: rgba(178,34,52,0.1);
            border-color: var(--tni-red);
            color: var(--tni-red);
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
                <li class="nav-item"><a class="nav-link" href="galeri.php">GALERI</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">LAPORAN</a></li>
                <li class="nav-item"><a class="nav-link active" href="kontak.php">KONTAK</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title" data-aos="fade-up">KONTAK KAMI</h1>
        <p class="page-breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php">Beranda</a> / <strong>Kontak</strong>
        </p>
    </div>
</section>

<!-- CONTACT INFO SECTION -->
<div class="container">
    <div class="row g-4 mb-5">
        <div class="col-md-4" data-aos="fade-up">
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="contact-info-title">Alamat</h3>
                <p class="contact-info-text">
                    <i class="fas fa-location-dot"></i> Jalan Lintas Ahmad Yani KM 6.5<br>
                    Kelurahan Kemelak Bidung Langit<br>
                    Kecamatan Baturaja Timur<br>
                    Kabupaten Ogan Komering Ulu<br>
                    Sumatera Selatan 32115
                </p>
            </div>
        </div>
        
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="contact-info-title">Telepon</h3>
                <p class="contact-info-text">
                    <i class="fas fa-phone-alt"></i> (0735) 321456<br>
                    <i class="fas fa-fax"></i> (0735) 321457<br>
                    <i class="fas fa-mobile-alt"></i> 0811-1234-5678
                </p>
            </div>
        </div>
        
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="contact-info-title">Email</h3>
                <p class="contact-info-text">
                    <i class="fas fa-envelope"></i> info@kodim0403oku.mil.id<br>
                    <i class="fas fa-envelope"></i> humas@kodim0403oku.mil.id<br>
                    <i class="fas fa-envelope"></i> laporan@kodim0403oku.mil.id
                </p>
            </div>
        </div>
    </div>
</div>

<!-- MAP & OFFICE HOURS -->
<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-right">
            <div class="map-card">
                <h3 class="form-title">
                    <i class="fas fa-map"></i> Lokasi Kami
                </h3>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.3855!2d104.1667!3d-4.1333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNMKwMDgnMDAuMCJTIDEwNMKwMTAnMDAuMCJF!5e0!3m2!1sid!2sid!4v1621234567890!5m2!1sid!2sid" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4" data-aos="fade-left">
            <div class="hours-card">
                <h3 class="hours-title">
                    <i class="fas fa-clock me-2"></i>Jam Operasional
                </h3>
                <div class="hours-item">
                    <span class="hours-day">Senin - Kamis</span>
                    <span class="hours-time">08.00 - 16.00</span>
                </div>
                <div class="hours-item">
                    <span class="hours-day">Jumat</span>
                    <span class="hours-time">08.00 - 16.30</span>
                </div>
                <div class="hours-item">
                    <span class="hours-day">Sabtu</span>
                    <span class="hours-time">08.00 - 12.00</span>
                </div>
                <div class="hours-item">
                    <span class="hours-day">Minggu & Libur</span>
                    <span class="hours-time">Libur</span>
                </div>
                
                <div class="emergency-contact">
                    <p class="mb-1">Layanan Darurat 24 Jam</p>
                    <div class="emergency-number">
                        <i class="fas fa-phone-alt me-2"></i>110
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CONTACT FORM -->
<div class="container mb-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Alert Messages -->
            <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="form-card" data-aos="fade-up">
                <h3 class="form-title">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </h3>
                
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">
                                <i class="fas fa-user"></i> Nama Lengkap
                            </label>
                            <input type="text" class="form-control" name="nama" required placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input type="email" class="form-control" name="email" required placeholder="contoh@email.com">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-phone"></i> Nomor HP (opsional)
                            </label>
                            <input type="text" class="form-control" name="no_hp" placeholder="081234567890">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">
                                <i class="fas fa-heading"></i> Subjek
                            </label>
                            <input type="text" class="form-control" name="subjek" required placeholder="Subjek pesan">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">
                            <i class="fas fa-align-left"></i> Pesan
                        </label>
                        <textarea class="form-control" name="pesan" rows="5" required placeholder="Tulis pesan Anda..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">
                                <i class="fas fa-shield-alt"></i> Verifikasi Keamanan
                            </label>
                            <div class="captcha-box">
                                <?= $angka1 ?> + <?= $angka2 ?> = ?
                                <input type="hidden" name="captcha_soal" value="<?= $captcha ?>">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">
                                <i class="fas fa-calculator"></i> Jawaban
                            </label>
                            <input type="number" class="form-control" name="captcha_hasil" required placeholder="Masukkan hasil penjumlahan">
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" name="kirim" class="btn-submit">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                        </button>
                        <button type="reset" class="btn-reset">
                            <i class="fas fa-undo me-2"></i>Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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

    // Auto hide alert after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
</body>
</html>