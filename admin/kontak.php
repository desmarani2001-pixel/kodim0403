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

// Proses tandai sudah dibaca
if(isset($_GET['baca'])){
    $id = (int)$_GET['baca'];
    $query = "UPDATE kontak_masuk SET status='sudah_dibaca' WHERE id=$id";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Pesan ditandai sudah dibaca!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate status: " . mysqli_error($conn);
    }
    header("Location: kontak.php");
    exit();
}

// Proses tandai belum dibaca
if(isset($_GET['belum_baca'])){
    $id = (int)$_GET['belum_baca'];
    $query = "UPDATE kontak_masuk SET status='belum_dibaca' WHERE id=$id";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Pesan ditandai belum dibaca!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate status: " . mysqli_error($conn);
    }
    header("Location: kontak.php");
    exit();
}

// Proses hapus pesan
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    
    $query = "DELETE FROM kontak_masuk WHERE id=$id";
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Pesan berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus pesan: " . mysqli_error($conn);
    }
    header("Location: kontak.php");
    exit();
}

// Proses balas pesan (simpan ke database atau redirect ke email)
if(isset($_POST['balas'])){
    $id = (int)$_POST['id'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subjek_balas = mysqli_real_escape_string($conn, $_POST['subjek_balas']);
    $pesan_balas = mysqli_real_escape_string($conn, $_POST['pesan_balas']);
    
    // Simpan ke database untuk history (opsional)
    $query = "INSERT INTO kontak_balasan (kontak_id, admin_id, subjek, pesan, created_at) 
              VALUES ($id, {$admin['id']}, '$subjek_balas', '$pesan_balas', NOW())";
    mysqli_query($conn, $query);
    
    // Redirect ke mailto untuk kirim email
    $mailto = "mailto:$email?subject=" . urlencode($subjek_balas) . "&body=" . urlencode($pesan_balas);
    header("Location: $mailto");
    exit();
}

// Filter
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Where clause
$where = "WHERE 1=1";
if($filter_status) {
    $where .= " AND status='$filter_status'";
}
if($search) {
    $where .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR subjek LIKE '%$search%' OR pesan LIKE '%$search%')";
}

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data kontak
$query = "SELECT * FROM kontak_masuk $where ORDER BY created_at DESC LIMIT $offset, $limit";
$kontak = mysqli_query($conn, $query);

// Statistik kontak
$stat_belum_dibaca = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk WHERE status='belum_dibaca'"))['total'];
$stat_sudah_dibaca = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak_masuk WHERE status='sudah_dibaca'"))['total'];

// Jika ada ID untuk detail
$detail_kontak = null;
if(isset($_GET['detail'])){
    $id = (int)$_GET['detail'];
    $query_detail = mysqli_query($conn, "SELECT * FROM kontak_masuk WHERE id=$id");
    $detail_kontak = mysqli_fetch_assoc($query_detail);
    
    // Tandai otomatis sudah dibaca saat dilihat detail
    if($detail_kontak && $detail_kontak['status'] == 'belum_dibaca'){
        mysqli_query($conn, "UPDATE kontak_masuk SET status='sudah_dibaca' WHERE id=$id");
        $detail_kontak['status'] = 'sudah_dibaca';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesan Kontak - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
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
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            border-radius: 50%;
            border: 3px solid var(--tni-gold);
            padding: 5px;
            background: white;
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
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i {
            color: var(--tni-red);
            font-size: 1.8rem;
        }

        .page-title span {
            color: var(--tni-green);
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

        /* STATISTIK CARDS */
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

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,103,71,0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-icon.belum {
            background: #ffc107;
        }

        .stat-icon.sudah {
            background: var(--tni-green);
        }

        .stat-icon.total {
            background: var(--tni-dark);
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
        }

        /* FILTER SECTION */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .filter-btn {
            background: white;
            border: 2px solid #dee2e6;
            color: var(--tni-dark);
            padding: 0.5rem 1.2rem;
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
            border-color: var(--tni-green);
        }

        .filter-btn.active {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
        }

        .filter-btn.belum.active { background: #ffc107; border-color: #ffc107; color: #856404; }
        .filter-btn.sudah.active { background: var(--tni-green); border-color: var(--tni-green); color: white; }

        .search-box {
            max-width: 300px;
        }

        /* TABLE CARD */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--tni-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-title i {
            color: var(--tni-red);
        }

        .btn-refresh {
            background: #6c757d;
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

        .btn-refresh:hover {
            background: #5a6268;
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

        .btn-read {
            background: #17a2b8;
            color: white;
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

        .btn-read:hover {
            background: #138496;
            transform: scale(1.05);
        }

        .btn-unread {
            background: #ffc107;
            color: #856404;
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

        .btn-unread:hover {
            background: #e0a800;
            transform: scale(1.05);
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
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete:hover {
            background: #8b1a1a;
            transform: scale(1.05);
        }

        .btn-reply {
            background: var(--tni-green);
            color: white;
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

        .btn-reply:hover {
            background: #008755;
            transform: scale(1.05);
        }

        /* BADGE STATUS */
        .badge-status {
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-belum {
            background: rgba(255,193,7,0.2);
            color: #856404;
            border: 1px solid #ffc107;
        }

        .badge-sudah {
            background: rgba(0,103,71,0.2);
            color: var(--tni-green);
            border: 1px solid var(--tni-green);
        }

        /* MODAL DETAIL */
        .detail-label {
            font-weight: 600;
            color: var(--tni-dark);
            width: 120px;
        }

        .detail-content {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--tni-gold);
        }

        .message-content {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--tni-red);
            font-style: italic;
            white-space: pre-line;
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

        /* PAGINATION */
        .pagination {
            margin-top: 2rem;
            justify-content: center;
        }

        .page-link {
            color: var(--tni-dark);
            border-radius: 50px;
            margin: 0 3px;
            border: 1px solid #dee2e6;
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

        /* TOGGLE SIDEBAR */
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
            .sidebar {
                left: -280px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .toggle-sidebar {
                display: block;
            }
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
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Insignia_of_the_Indonesian_Army.svg/1200px-Insignia_of_the_Indonesian_Army.svg.png" alt="Logo">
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

        <div class="menu-title">Manajemen</div>
        <a href="laporan.php">
            <i class="fas fa-file-alt"></i>
            <span>Laporan Masyarakat</span>
        </a>
        <a href="kontak.php" class="active">
            <i class="fas fa-envelope"></i>
            <span>Pesan Kontak</span>
            <?php if($stat_belum_dibaca > 0): ?>
                <span class="badge bg-danger ms-auto"><?= $stat_belum_dibaca ?></span>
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
            <i class="fas fa-envelope"></i> Kelola <span>Pesan Kontak</span>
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

    <!-- Alert Messages -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- STATISTIK CARDS -->
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-label">Total Pesan</div>
            <div class="stat-number"><?= $total_data ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon belum">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-label">Belum Dibaca</div>
            <div class="stat-number"><?= $stat_belum_dibaca ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon sudah">
                <i class="fas fa-envelope-open"></i>
            </div>
            <div class="stat-label">Sudah Dibaca</div>
            <div class="stat-number"><?= $stat_sudah_dibaca ?></div>
        </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="filter-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="mb-3 mb-md-0">
                    <strong class="me-3">Filter Status:</strong>
                    <a href="kontak.php" class="filter-btn <?= !$filter_status ? 'active' : '' ?>">Semua</a>
                    <a href="?status=belum_dibaca" class="filter-btn belum <?= $filter_status == 'belum_dibaca' ? 'active' : '' ?>">
                        <i class="fas fa-envelope me-1"></i>Belum Dibaca (<?= $stat_belum_dibaca ?>)
                    </a>
                    <a href="?status=sudah_dibaca" class="filter-btn sudah <?= $filter_status == 'sudah_dibaca' ? 'active' : '' ?>">
                        <i class="fas fa-envelope-open me-1"></i>Sudah Dibaca (<?= $stat_sudah_dibaca ?>)
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <form method="GET" class="search-box">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Cari nama/email/subjek..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i>
                Daftar Pesan Kontak
            </div>
            <div>
                <span class="text-muted me-3">Total: <?= $total_data ?> pesan</span>
                <a href="kontak.php" class="btn-refresh">
                    <i class="fas fa-sync-alt"></i> Refresh
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = $offset + 1;
                    if(mysqli_num_rows($kontak) > 0):
                        while($row = mysqli_fetch_assoc($kontak)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if($row['status'] == 'belum_dibaca'): ?>
                                <span class="badge-status badge-belum"><i class="fas fa-envelope me-1"></i>Belum Dibaca</span>
                            <?php else: ?>
                                <span class="badge-status badge-sudah"><i class="fas fa-envelope-open me-1"></i>Sudah Dibaca</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <strong><?= htmlspecialchars(substr($row['subjek'] ?? 'Tidak ada subjek', 0, 30)) ?>...</strong>
                        </td>
                        <td>
                            <a href="?detail=<?= $row['id'] ?>" class="btn-view me-1" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id'] ?>">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            
                            <?php if($row['status'] == 'belum_dibaca'): ?>
                                <a href="?baca=<?= $row['id'] ?>" class="btn-read me-1" title="Tandai sudah dibaca">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php else: ?>
                                <a href="?belum_baca=<?= $row['id'] ?>" class="btn-unread me-1" title="Tandai belum dibaca">
                                    <i class="fas fa-clock"></i>
                                </a>
                            <?php endif; ?>
                            
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <!-- Modal Detail untuk setiap pesan -->
                    <div class="modal fade" id="detailModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-envelope me-2"></i>Detail Pesan dari <?= htmlspecialchars($row['nama']) ?>
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="detail-content">
                                                <strong><i class="fas fa-user me-2"></i>Nama:</strong><br>
                                                <?= htmlspecialchars($row['nama']) ?>
                                            </div>
                                            <div class="detail-content">
                                                <strong><i class="fas fa-envelope me-2"></i>Email:</strong><br>
                                                <?= htmlspecialchars($row['email']) ?>
                                            </div>
                                            <?php if($row['no_hp']): ?>
                                            <div class="detail-content">
                                                <strong><i class="fas fa-phone me-2"></i>No. HP:</strong><br>
                                                <?= htmlspecialchars($row['no_hp']) ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="detail-content">
                                                <strong><i class="fas fa-calendar me-2"></i>Tanggal:</strong><br>
                                                <?= date('d F Y H:i', strtotime($row['created_at'])) ?> WIB
                                            </div>
                                            <div class="detail-content">
                                                <strong><i class="fas fa-tag me-2"></i>Subjek:</strong><br>
                                                <?= htmlspecialchars($row['subjek'] ?? 'Tidak ada subjek') ?>
                                            </div>
                                            <div class="detail-content">
                                                <strong><i class="fas fa-info-circle me-2"></i>Status:</strong><br>
                                                <?php if($row['status'] == 'belum_dibaca'): ?>
                                                    <span class="badge-status badge-belum">Belum Dibaca</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-sudah">Sudah Dibaca</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <div class="message-content">
                                            <strong><i class="fas fa-comment me-2"></i>Isi Pesan:</strong><br>
                                            <?= nl2br(htmlspecialchars($row['pesan'])) ?>
                                        </div>
                                    </div>

                                    <!-- Form Balas Pesan -->
                                    <div class="mt-4 border-top pt-3">
                                        <h6 class="mb-3"><i class="fas fa-reply me-2" style="color: var(--tni-green);"></i>Balas Pesan</h6>
                                        <form method="POST" action="" target="_blank">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="email" value="<?= $row['email'] ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Subjek Balasan</label>
                                                <input type="text" class="form-control" name="subjek_balas" value="Re: <?= htmlspecialchars($row['subjek'] ?? 'Pesan dari KODIM 0403/OKU') ?>" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Isi Balasan</label>
                                                <textarea class="form-control" name="pesan_balas" rows="4" required>Yth. <?= htmlspecialchars($row['nama']) ?>,

Terima kasih atas pesan yang Anda kirimkan melalui website KODIM 0403/OKU. Berikut tanggapan kami:

[Isi tanggapan Anda di sini]

Hormat kami,
Admin KODIM 0403/OKU</textarea>
                                            </div>
                                            
                                            <div class="text-end">
                                                <button type="submit" name="balas" class="btn-reply">
                                                    <i class="fas fa-paper-plane me-2"></i>Kirim Balasan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada pesan kontak</h5>
                            <p class="text-muted">Tidak ada pesan yang ditemukan</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page-1 ?><?= $filter_status ? '&status='.$filter_status : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">Sebelumnya</a>
                </li>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= $filter_status ? '&status='.$filter_status : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page+1 ?><?= $filter_status ? '&status='.$filter_status : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">Selanjutnya</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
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

    // Auto hide alert after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // Auto open modal jika ada parameter detail
    <?php if(isset($_GET['detail'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        var detailModal = new bootstrap.Modal(document.getElementById('detailModal<?= $_GET['detail'] ?>'));
        detailModal.show();
    });
    <?php endif; ?>
</script>
</body>
</html>