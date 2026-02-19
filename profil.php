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

// Fungsi untuk mengecek apakah tabel ada
function tableExists($conn, $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    return $result && mysqli_num_rows($result) > 0;
}

// Fungsi untuk mengecek apakah kolom ada di tabel
function columnExists($conn, $table, $column) {
    $result = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE '$column'");
    return $result && mysqli_num_rows($result) > 0;
}

// ========== AMBIL DATA DARI DATABASE ==========

// Ambil data pengaturan website
$pengaturan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));

// Ambil data Dandim dari struktur_organisasi
$query_dandim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Komandan%' OR jabatan LIKE '%Dandim%' LIMIT 1");
$dandim = mysqli_fetch_assoc($query_dandim);

// Ambil data Kasdim dari struktur_organisasi
$query_kasdim = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE jabatan LIKE '%Kepala Staf%' OR jabatan LIKE '%Kasdim%' LIMIT 1");
$kasdim = mysqli_fetch_assoc($query_kasdim);

// Ambil data sejarah dari tabel sejarah
$sejarah_data = [];
if(tableExists($conn, 'sejarah')) {
    if(columnExists($conn, 'sejarah', 'urutan')) {
        $query_sejarah = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY urutan ASC");
    } elseif(columnExists($conn, 'sejarah', 'tahun')) {
        $query_sejarah = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY tahun ASC");
    } else {
        $query_sejarah = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY id ASC");
    }
    
    while($row = mysqli_fetch_assoc($query_sejarah)) {
        $sejarah_data[] = $row;
    }
}

// Ambil data misi dari tabel misi
$misi_data = [];
if(tableExists($conn, 'misi')) {
    if(columnExists($conn, 'misi', 'urutan')) {
        $query_misi = mysqli_query($conn, "SELECT * FROM misi ORDER BY urutan ASC");
    } else {
        $query_misi = mysqli_query($conn, "SELECT * FROM misi ORDER BY id ASC");
    }
    
    while($row = mysqli_fetch_assoc($query_misi)) {
        $misi_data[] = $row;
    }
}

// Ambil data visi dari pengaturan
$visi = $pengaturan['visi'] ?? '"Terwujudnya KODIM 0403/OKU yang Profesional, Modern, dan Tangguh sebagai Alat Pertahanan Negara di Wilayah Kabupaten Ogan Komering Ulu"';

// Ambil data tugas dari pengaturan
$tugas = $pengaturan['tugas'] ?? '<p>Berdasarkan Undang-Undang RI No. 34 Tahun 2004 tentang TNI, tugas pokok KODIM 0403/OKU sebagai bagian dari TNI AD adalah:</p>
<ul>
    <li>Menegakkan kedaulatan negara dan mempertahankan keutuhan wilayah NKRI di Kabupaten Ogan Komering Ulu</li>
    <li>Melindungi segenap bangsa dan seluruh tumpah darah Indonesia di wilayah OKU</li>
    <li>Melaksanakan operasi militer untuk perang dan operasi militer selain perang</li>
    <li>Ikut serta dalam tugas pemeliharaan perdamaian regional dan internasional</li>
</ul>';

// ========== PERBAIKAN: Ambil data nilai dari pengaturan ==========
$nilai_text = $pengaturan['nilai'] ?? '';

// Parse nilai_text untuk menampilkan Sapta Marga dan 8 Wajib TNI dengan format yang benar
$sapta_marga = [];
$wajib_tni = [];

if(!empty($nilai_text)) {
    // Parse HTML untuk mendapatkan Sapta Marga dan 8 Wajib TNI
    // Ini adalah pendekatan sederhana, untuk parsing HTML yang lebih kompleks bisa menggunakan DOMDocument
    $lines = explode("\n", $nilai_text);
    $current_section = '';
    
    foreach($lines as $line) {
        if(strpos($line, 'Sapta Marga') !== false) {
            $current_section = 'sapta';
        } elseif(strpos($line, '8 Wajib TNI') !== false) {
            $current_section = 'wajib';
        } elseif(strpos($line, '<li>') !== false && $current_section != '') {
            // Ambil teks dalam tag li
            preg_match('/<li>(.*?)<\/li>/', $line, $matches);
            if(isset($matches[1])) {
                if($current_section == 'sapta') {
                    $sapta_marga[] = strip_tags($matches[1]);
                } elseif($current_section == 'wajib') {
                    $wajib_tni[] = strip_tags($matches[1]);
                }
            }
        }
    }
}

// Jika tidak ada data dari database, gunakan data default
if(empty($sapta_marga)) {
    $sapta_marga = [
        'Kami warga negara negara kesatuan Republik Indonesia',
        'Kami patriot pembela bangsa dan negara',
        'Kami ksatria yang beriman dan bertakwa kepada Tuhan YME',
        'Kami menjunjung tinggi kehormatan prajurit',
        'Kami berjuang di jalan kebenaran',
        'Kami rela berkorban untuk bangsa dan negara',
        'Kami setia kepada pemimpin dan atasan'
    ];
}

if(empty($wajib_tni)) {
    $wajib_tni = [
        'Bersikap ramah tamah terhadap rakyat',
        'Bersikap sopan santun terhadap rakyat',
        'Menjaga kehormatan wanita',
        'Menjaga kehormatan diri di muka umum',
        'Senantiasa menjadi contoh dalam perbuatan',
        'Tidak pernah menyakiti rakyat',
        'Tidak sewenang-wenang terhadap rakyat',
        'Mencintai rakyat dengan segenap jiwa'
    ];
}

// Ambil data motto dari pengaturan
$motto = $pengaturan['motto'] ?? '"Dari Rakyat, Oleh Rakyat, Untuk Rakyat"';

// Ambil data kontak darurat dari pengaturan
$kontak_darurat = $pengaturan['kontak_darurat'] ?? '110';

// Jika data kosong, gunakan data default untuk Dandim dan Kasdim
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

// Data nilai-nilai (untuk card, bisa dikombinasikan dengan database jika diperlukan)
$nilai_cards = [
    [
        'icon' => 'fa-shield-alt',
        'judul' => 'Sapta Marga',
        'deskripsi' => 'Tujuh jalan kehormatan yang menjadi pedoman hidup setiap prajurit TNI'
    ],
    [
        'icon' => 'fa-hand-holding-heart',
        'judul' => 'Sumpah Prajurit',
        'deskripsi' => 'Ikrar kesetiaan dan pengabdian kepada bangsa dan negara'
    ],
    [
        'icon' => 'fa-flag',
        'judul' => '8 Wajib TNI',
        'deskripsi' => 'Kewajiban yang harus dilaksanakan oleh setiap prajurit TNI'
    ],
    [
        'icon' => 'fa-users',
        'judul' => 'Bersama Rakyat',
        'deskripsi' => 'TNI berasal dari rakyat, bekerja untuk rakyat, dan bersama rakyat'
    ]
];

// Data wilayah kerja (bisa diambil dari database jika diperlukan)
$kecamatan = [
    'Baturaja Timur', 'Baturaja Barat', 'Lengkiti', 'Sosoh Buay Rayap',
    'Pengandonan', 'Semidang Aji', 'Ulu Ogan', 'Muara Jaya',
    'Peninjauan', 'Lubuk Batang', 'Sinar Peninjauan', 'Kedaton Peninjauan Kayuagung'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - KODIM 0403/OKU</title>
    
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

        /* GREETING CARD */
        .greeting-card {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .greeting-card::before {
            content: '“';
            position: absolute;
            top: -50px;
            left: -20px;
            font-size: 200px;
            color: rgba(255,215,0,0.1);
            font-family: serif;
        }
        
        .dandim-photo {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--tni-gold);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ccc, #999);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .dandim-name {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--tni-dark);
            margin-bottom: 0.3rem;
        }
        
        .dandim-rank {
            color: var(--tni-red);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .dandim-position {
            background: var(--tni-gold);
            color: var(--tni-dark);
            padding: 0.3rem 1.5rem;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .greeting-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #4a5568;
            position: relative;
            z-index: 2;
        }
        
        .greeting-signature {
            margin-top: 2rem;
            font-style: italic;
            color: var(--tni-red);
        }

        /* TAB NAVIGATION */
        .nav-tabs-custom {
            border-bottom: 3px solid var(--tni-gold);
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .nav-tabs-custom .nav-link {
            border: none;
            background: #f8f9fa;
            color: var(--tni-dark);
            font-weight: 600;
            padding: 0.8rem 1.8rem;
            border-radius: 50px 50px 0 0;
            transition: all 0.3s;
        }
        
        .nav-tabs-custom .nav-link:hover {
            background: var(--tni-gold);
            color: var(--tni-dark);
        }
        
        .nav-tabs-custom .nav-link.active {
            background: var(--tni-green);
            color: white;
        }
        
        .nav-tabs-custom .nav-link i {
            margin-right: 8px;
        }

        /* CONTENT CARD */
        .content-card {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,103,71,0.1);
            margin-bottom: 2rem;
        }

        /* TIMELINE */
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            left: 30px;
            height: 100%;
            width: 4px;
            background: var(--tni-gold);
            border-radius: 2px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 80px;
            margin-bottom: 40px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            width: 30px;
            height: 30px;
            background: var(--tni-green);
            border: 4px solid var(--tni-gold);
            border-radius: 50%;
            z-index: 2;
        }
        
        .timeline-year {
            position: absolute;
            left: 0;
            top: 0;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--tni-red);
            width: 60px;
            text-align: right;
        }
        
        .timeline-content {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 1.5rem;
            border-left: 4px solid var(--tni-green);
        }
        
        .timeline-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        /* VISI MISI */
        .visi-card {
            background: linear-gradient(135deg, var(--tni-green), #004d35);
            color: white;
            border-radius: 30px;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .visi-card::before {
            content: '🎯';
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(15deg);
        }
        
        .visi-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .visi-text {
            font-size: 1.2rem;
            line-height: 1.8;
            position: relative;
            z-index: 2;
        }
        
        .misi-list {
            list-style: none;
            padding: 0;
        }
        
        .misi-list li {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 4px solid var(--tni-red);
        }
        
        .misi-list li i {
            color: var(--tni-gold);
            font-size: 1.3rem;
            margin-top: 3px;
        }

        /* NILAI CARD */
        .nilai-card {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 2rem 1.5rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s;
            border: 1px solid rgba(0,103,71,0.1);
        }
        
        .nilai-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,103,71,0.15);
            background: white;
        }
        
        .nilai-icon {
            width: 80px;
            height: 80px;
            background: var(--tni-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--tni-dark);
            font-size: 2rem;
        }
        
        .nilai-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        /* TUGAS LIST */
        .tugas-list {
            list-style: none;
            padding: 0;
        }
        
        .tugas-list li {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 1.2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 4px solid var(--tni-gold);
        }
        
        .tugas-list li i {
            color: var(--tni-red);
            font-size: 1.3rem;
            margin-top: 3px;
        }

        /* WILAYAH GRID */
        .wilayah-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .wilayah-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        
        .wilayah-item:hover {
            background: var(--tni-green);
            color: white;
            transform: translateY(-5px);
        }
        
        .wilayah-item i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--tni-gold);
        }

        /* HUKUM LIST */
        .hukum-list {
            list-style: none;
            padding: 0;
        }
        
        .hukum-list li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 15px;
        }
        
        .hukum-list li i {
            color: var(--tni-red);
            font-size: 1.5rem;
            width: 40px;
            text-align: center;
        }
        
        .hukum-list li strong {
            color: var(--tni-dark);
        }

        /* MOTTO */
        .motto-box {
            background: linear-gradient(135deg, var(--tni-red), #8b1a1a);
            color: white;
            padding: 3rem;
            border-radius: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .motto-box::before {
            content: '⚔️';
            position: absolute;
            left: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
            transform: rotate(15deg);
        }
        
        .motto-text {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        
        .motto-source {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        /* NILAI DETAIL SECTION */
        .nilai-detail {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 20px;
            height: 100%;
        }
        
        .nilai-detail h5 {
            color: var(--tni-dark);
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--tni-gold);
            padding-bottom: 0.5rem;
        }
        
        .nilai-detail ol {
            padding-left: 1.2rem;
            margin-bottom: 0;
        }
        
        .nilai-detail li {
            margin-bottom: 0.5rem;
            color: #4a5568;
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
                <li class="nav-item"><a class="nav-link active" href="profil.php">PROFIL</a></li>
                <li class="nav-item"><a class="nav-link" href="struktur.php">STRUKTUR</a></li>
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
        <h1 class="page-title" data-aos="fade-up">PROFIL KODIM 0403/OKU</h1>
        <p class="page-breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php">Beranda</a> / <strong>Profil</strong>
        </p>
    </div>
</section>

<!-- GREETING SECTION -->
<div class="container">
    <div class="greeting-card" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center">
                <div class="dandim-photo mx-auto">
                    <i class="fas fa-user-shield fa-5x" style="color: white;"></i>
                </div>
                <div class="dandim-name"><?= htmlspecialchars($dandim['nama']) ?></div>
                <div class="dandim-rank"><?= htmlspecialchars($dandim['pangkat']) ?></div>
                <div class="dandim-position">Komandan Kodim 0403/OKU</div>
            </div>
            <div class="col-lg-8">
                <div class="greeting-text">
                    <p>Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                    <p>Salam sejahtera bagi kita semua. Puji syukur kehadirat Allah SWT, Tuhan Yang Maha Esa, atas segala rahmat dan karunia-Nya sehingga kita dapat terus bersama dalam mengabdi kepada bangsa dan negara.</p>
                    <p>Selamat datang di website resmi KODIM 0403/OKU. Website ini hadir sebagai wujud komitmen kami untuk memberikan pelayanan informasi yang transparan, akuntabel, dan mudah diakses oleh seluruh masyarakat. Kami berharap melalui website ini, masyarakat dapat memperoleh informasi yang dibutuhkan seputar kegiatan dan program KODIM 0403/OKU.</p>
                    <p>Mari kita jaga bersama persatuan dan kesatuan NKRI, serta terus bersinergi membangun Kabupaten Ogan Komering Ulu yang lebih maju dan sejahtera.</p>
                    <div class="greeting-signature">
                        <p>Wassalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                        <p><strong><?= htmlspecialchars($dandim['nama']) ?></strong><br><?= htmlspecialchars($dandim['pangkat']) ?><br>Komandan Kodim 0403/OKU</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container py-4">
    <!-- TAB NAVIGATION -->
    <ul class="nav nav-tabs-custom" id="profilTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="sejarah-tab" data-bs-toggle="tab" data-bs-target="#sejarah" type="button" role="tab">
                <i class="fas fa-history"></i> Sejarah
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab">
                <i class="fas fa-bullseye"></i> Visi & Misi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tugas-tab" data-bs-toggle="tab" data-bs-target="#tugas" type="button" role="tab">
                <i class="fas fa-tasks"></i> Tugas & Fungsi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="hukum-tab" data-bs-toggle="tab" data-bs-target="#hukum" type="button" role="tab">
                <i class="fas fa-gavel"></i> Dasar Hukum
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="wilayah-tab" data-bs-toggle="tab" data-bs-target="#wilayah" type="button" role="tab">
                <i class="fas fa-map-marked-alt"></i> Wilayah
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="nilai-tab" data-bs-toggle="tab" data-bs-target="#nilai" type="button" role="tab">
                <i class="fas fa-star"></i> Nilai-nilai
            </button>
        </li>
    </ul>

    <!-- TAB CONTENT -->
    <div class="tab-content" id="profilTabContent">
        <!-- SEJARAH -->
        <div class="tab-pane fade show active" id="sejarah" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-history"></i>Sejarah KODIM 0403/OKU</h3>
                
                <div class="timeline">
                    <?php if(!empty($sejarah_data)): ?>
                        <?php foreach($sejarah_data as $item): ?>
                        <div class="timeline-item">
                            <div class="timeline-year"><?= htmlspecialchars($item['tahun']) ?></div>
                            <div class="timeline-content">
                                <h4 class="timeline-title"><?= htmlspecialchars($item['judul']) ?></h4>
                                <p><?= htmlspecialchars($item['deskripsi']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Data default jika tidak ada di database -->
                        <div class="timeline-item">
                            <div class="timeline-year">1945</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Awal Berdiri</h4>
                                <p>KODIM 0403/OKU berdiri sebagai bagian dari struktur pertahanan keamanan di wilayah Ogan Komering Ulu pasca kemerdekaan RI.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">1950</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Masa Revolusi</h4>
                                <p>Berperan aktif dalam mempertahankan kemerdekaan dan menumpas gerakan separatis di wilayah Sumatera Selatan.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">1965</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Masa Orde Baru</h4>
                                <p>Konsolidasi organisasi dan penguatan struktur kewilayahan di Kabupaten Ogan Komering Ulu.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">1998</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Era Reformasi</h4>
                                <p>Bertransformasi mengikuti paradigma baru TNI dengan tetap mempertahankan profesionalisme.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2010</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Modernisasi</h4>
                                <p>Pengembangan kapabilitas dan peningkatan kualitas sumber daya manusia prajurit.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2024</div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">KODIM Modern</h4>
                                <p>KODIM 0403/OKU terus berinovasi dalam pelayanan kepada masyarakat dan pengabdian kepada bangsa.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- VISI & MISI -->
        <div class="tab-pane fade" id="visi" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-bullseye"></i>Visi & Misi</h3>
                
                <div class="visi-card">
                    <h4 class="visi-title"><i class="fas fa-eye"></i> Visi</h4>
                    <p class="visi-text"><?= htmlspecialchars($visi) ?></p>
                </div>
                
                <h4 class="mt-4 mb-3"><i class="fas fa-list"></i> Misi</h4>
                <ul class="misi-list">
                    <?php if(!empty($misi_data)): ?>
                        <?php foreach($misi_data as $misi): ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong><?= htmlspecialchars($misi['deskripsi']) ?></strong>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Data default jika tidak ada di database -->
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Memelihara dan meningkatkan profesionalisme prajurit</strong>
                                <p class="text-muted mb-0">Melalui pendidikan, pelatihan, dan pembinaan yang berkelanjutan</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Membangun kekuatan pertahanan yang modern</strong>
                                <p class="text-muted mb-0">Dengan didukung alutsista yang memadai dan teknologi terkini</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Menjaga kedaulatan dan keutuhan NKRI</strong>
                                <p class="text-muted mb-0">Di wilayah Kabupaten Ogan Komering Ulu dan sekitarnya</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Membantu tugas pemerintahan dan pembangunan</strong>
                                <p class="text-muted mb-0">Bersinergi dengan pemerintah daerah dan instansi terkait</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Memperkuat sinergi dengan rakyat dan instansi terkait</strong>
                                <p class="text-muted mb-0">Melalui komunikasi sosial dan kemanunggalan TNI dengan rakyat</p>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- TUGAS & FUNGSI -->
        <div class="tab-pane fade" id="tugas" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-tasks"></i>Tugas & Fungsi</h3>
                
                <div class="tugas-content">
                    <?= $tugas ?>
                </div>
                
                <h5 class="mt-4"><i class="fas fa-cog" style="color: var(--tni-red);"></i> Fungsi:</h5>
                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <div class="nilai-card">
                            <div class="nilai-icon" style="background: var(--tni-green); color: white;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h6 class="fw-bold">Penangkal</h6>
                            <p class="small text-muted">Terhadap setiap bentuk ancaman militer di wilayah</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="nilai-card">
                            <div class="nilai-icon" style="background: var(--tni-red); color: white;">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h6 class="fw-bold">Penindak</h6>
                            <p class="small text-muted">Terhadap setiap ancaman yang mengganggu kedaulatan</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="nilai-card">
                            <div class="nilai-icon" style="background: var(--tni-gold); color: var(--tni-dark);">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <h6 class="fw-bold">Pemulih</h6>
                            <p class="small text-muted">Kondisi keamanan yang terganggu akibat konflik</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DASAR HUKUM -->
        <div class="tab-pane fade" id="hukum" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-gavel"></i>Dasar Hukum</h3>
                
                <ul class="hukum-list">
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>UUD 1945 Pasal 10 dan Pasal 30</strong>
                            <p class="text-muted mb-0">Dasar konstitusional TNI sebagai alat pertahanan negara</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>UU RI No. 3 Tahun 2002</strong>
                            <p class="text-muted mb-0">Tentang Pertahanan Negara</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>UU RI No. 34 Tahun 2004</strong>
                            <p class="text-muted mb-0">Tentang Tentara Nasional Indonesia</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>Perpres No. 10 Tahun 2010</strong>
                            <p class="text-muted mb-0">Tentang Susunan Organisasi TNI</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>Perpang TNI No. 45 Tahun 2019</strong>
                            <p class="text-muted mb-0">Tentang Doktrin TNI "Tri Dharma Eka Karma"</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-file-pdf" style="color: var(--tni-red);"></i>
                        <div>
                            <strong>Skep Kasad No. 182/IX/2007</strong>
                            <p class="text-muted mb-0">Tentang Organisasi dan Tugas Kodim</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- WILAYAH KERJA -->
        <div class="tab-pane fade" id="wilayah" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-map-marked-alt"></i>Wilayah Kerja</h3>
                
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="mb-3"><i class="fas fa-building" style="color: var(--tni-red);"></i> Koramil Jajaran</h5>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item bg-light d-flex justify-content-between align-items-center">
                                Koramil 0403-01/Baturaja
                                <span class="badge bg-success">12 Desa</span>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between align-items-center">
                                Koramil 0403-02/Lubuk Raja
                                <span class="badge bg-success">8 Desa</span>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between align-items-center">
                                Koramil 0403-03/Pengandonan
                                <span class="badge bg-success">10 Desa</span>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between align-items-center">
                                Koramil 0403-04/Muara Jaya
                                <span class="badge bg-success">7 Desa</span>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between align-items-center">
                                Koramil 0403-05/Semidang Aji
                                <span class="badge bg-success">9 Desa</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="mb-3"><i class="fas fa-map-pin" style="color: var(--tni-red);"></i> Kecamatan</h5>
                        <div class="wilayah-grid">
                            <?php foreach($kecamatan as $kec): ?>
                            <div class="wilayah-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= htmlspecialchars($kec) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="alert alert-info" style="background: rgba(0,103,71,0.05); border-color: var(--tni-green);">
                        <i class="fas fa-info-circle me-2" style="color: var(--tni-green);"></i>
                        <strong>Luas Wilayah:</strong> ± 4.797 km² dengan jumlah penduduk ± 450.000 jiwa
                    </div>
                </div>
            </div>
        </div>

        <!-- NILAI-NILAI -->
        <div class="tab-pane fade" id="nilai" role="tabpanel">
            <div class="content-card" data-aos="fade-up">
                <h3 class="section-title"><i class="fas fa-star"></i>Nilai-nilai TNI</h3>
                
                <div class="row g-4">
                    <?php foreach($nilai_cards as $item): ?>
                    <div class="col-md-6">
                        <div class="nilai-card">
                            <div class="nilai-icon">
                                <i class="fas <?= $item['icon'] ?>"></i>
                            </div>
                            <h4 class="nilai-title"><?= $item['judul'] ?></h4>
                            <p class="text-muted"><?= $item['deskripsi'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="motto-box mt-5">
                    <div class="motto-text"><?= htmlspecialchars($motto) ?></div>
                    <div class="motto-source">- Motto TNI -</div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="nilai-detail">
                            <h5><i class="fas fa-scroll me-2" style="color: var(--tni-red);"></i>Sapta Marga</h5>
                            <ol>
                                <?php foreach($sapta_marga as $item): ?>
                                <li><?= htmlspecialchars($item) ?></li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="nilai-detail">
                            <h5><i class="fas fa-flag me-2" style="color: var(--tni-red);"></i>8 Wajib TNI</h5>
                            <ol>
                                <?php foreach($wajib_tni as $item): ?>
                                <li><?= htmlspecialchars($item) ?></li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </div>
                </div>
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
                            <div class="pangdam-name"><?= htmlspecialchars($kasdim['nama']) ?></div>
                            <div class="pangdam-title">KEPALA STAF KODIM 0403/OKU</div>
                            <p class="small text-muted mt-2"><?= htmlspecialchars($kasdim['pangkat']) ?></p>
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
                <p><?= htmlspecialchars($pengaturan['tentang'] ?? 'Website Resmi Komando Distrik Militer 0403 Ogan Komering Ulu yang menyajikan informasi terpercaya tentang kegiatan, program, dan pengabdian TNI untuk masyarakat OKU.') ?></p>
                <div class="social-links mt-3">
                    <?php if(!empty($pengaturan['facebook'])): ?>
                    <a href="https://facebook.com/<?= $pengaturan['facebook'] ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($pengaturan['instagram'])): ?>
                    <a href="https://instagram.com/<?= $pengaturan['instagram'] ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($pengaturan['youtube'])): ?>
                    <a href="https://youtube.com/<?= $pengaturan['youtube'] ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($pengaturan['twitter'])): ?>
                    <a href="https://twitter.com/<?= $pengaturan['twitter'] ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <h5>Kontak Kami</h5>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt me-2" style="color: var(--tni-gold);"></i> <?= htmlspecialchars($pengaturan['alamat'] ?? 'Jalan Lintas Ahmad Yani KM 6.5, Kelurahan Kemelak Bidung Langit, Kec. Baturaja Timur') ?></li>
                    <li><i class="fas fa-phone me-2" style="color: var(--tni-gold);"></i> <?= htmlspecialchars($pengaturan['telepon'] ?? '(0735) 321456') ?></li>
                    <li><i class="fas fa-envelope me-2" style="color: var(--tni-gold);"></i> <?= htmlspecialchars($pengaturan['email'] ?? 'info@kodim0403oku.mil.id') ?></li>
                    <li><i class="fas fa-phone-alt me-2" style="color: var(--tni-red);"></i> Darurat: <?= htmlspecialchars($kontak_darurat) ?></li>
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