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

// Proses upload galeri
if(isset($_POST['tambah'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    
    // Upload file
    $file = '';
    if($_FILES['file']['name']){
        $target_dir = "../uploads/galeri/";
        
        // Buat folder jika belum ada
        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        
        // Generate nama file unik
        $file_extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $file = time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        $target_file = $target_dir . $file;
        
        // Validasi berdasarkan tipe
        if($tipe == 'foto'){
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $max_size = 5 * 1024 * 1024; // 5MB untuk foto
        } else {
            $allowed_types = ['mp4', 'avi', 'mov', 'mkv', 'webm'];
            $max_size = 50 * 1024 * 1024; // 50MB untuk video
        }
        
        if(in_array($file_extension, $allowed_types)){
            if($_FILES['file']['size'] <= $max_size){
                if(move_uploaded_file($_FILES['file']['tmp_name'], $target_file)){
                    // Upload sukses
                } else {
                    $error = "Gagal upload file! Error: " . $_FILES['file']['error'];
                    $file = '';
                }
            } else {
                $max_size_mb = $max_size / (1024 * 1024);
                $error = "Ukuran file maksimal $max_size_mb MB!";
                $file = '';
            }
        } else {
            $error = "Format file tidak diizinkan untuk tipe $tipe!";
            $file = '';
        }
    } else {
        $error = "File wajib diupload!";
    }
    
    // Query insert
    if($file){
        $query = "INSERT INTO galeri (judul, deskripsi, file, tipe, kategori, tanggal) 
                  VALUES ('$judul', '$deskripsi', '$file', '$tipe', '$kategori', CURDATE())";
        
        if(mysqli_query($conn, $query)){
            $_SESSION['success'] = "Galeri berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan galeri: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = $error;
    }
    header("Location: galeri.php");
    exit();
}

// Proses edit galeri
if(isset($_POST['edit'])){
    $id = (int)$_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    
    // Ambil data lama
    $query_old = mysqli_query($conn, "SELECT * FROM galeri WHERE id=$id");
    $old_data = mysqli_fetch_assoc($query_old);
    $file = $old_data['file'];
    
    // Jika upload file baru
    if($_FILES['file']['name']){
        $target_dir = "../uploads/galeri/";
        
        // Hapus file lama
        if(file_exists($target_dir . $old_data['file'])){
            unlink($target_dir . $old_data['file']);
        }
        
        // Upload file baru
        $file_extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $file = time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        $target_file = $target_dir . $file;
        
        // Validasi berdasarkan tipe
        if($tipe == 'foto'){
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $max_size = 5 * 1024 * 1024;
        } else {
            $allowed_types = ['mp4', 'avi', 'mov', 'mkv', 'webm'];
            $max_size = 50 * 1024 * 1024;
        }
        
        if(in_array($file_extension, $allowed_types)){
            if($_FILES['file']['size'] <= $max_size){
                if(!move_uploaded_file($_FILES['file']['tmp_name'], $target_file)){
                    $error = "Gagal upload file!";
                    $file = $old_data['file'];
                }
            } else {
                $max_size_mb = $max_size / (1024 * 1024);
                $error = "Ukuran file maksimal $max_size_mb MB!";
                $file = $old_data['file'];
            }
        } else {
            $error = "Format file tidak diizinkan untuk tipe $tipe!";
            $file = $old_data['file'];
        }
    }
    
    // Query update
    $query = "UPDATE galeri SET 
              judul='$judul', 
              deskripsi='$deskripsi', 
              file='$file', 
              tipe='$tipe', 
              kategori='$kategori' 
              WHERE id=$id";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Galeri berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate galeri: " . mysqli_error($conn);
    }
    header("Location: galeri.php");
    exit();
}

// Proses hapus galeri
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    
    // Ambil data file
    $query_file = mysqli_query($conn, "SELECT file FROM galeri WHERE id=$id");
    $data = mysqli_fetch_assoc($query_file);
    
    // Hapus file
    if($data && file_exists("../uploads/galeri/" . $data['file'])){
        unlink("../uploads/galeri/" . $data['file']);
    }
    
    // Hapus data
    $query = "DELETE FROM galeri WHERE id=$id";
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Galeri berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus galeri: " . mysqli_error($conn);
    }
    header("Location: galeri.php");
    exit();
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter
$filter_tipe = isset($_GET['tipe']) ? mysqli_real_escape_string($conn, $_GET['tipe']) : '';

// Where clause
$where = "WHERE 1=1";
if($filter_tipe) {
    $where .= " AND tipe='$filter_tipe'";
}

// Hitung total data
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data galeri
$query = "SELECT * FROM galeri $where ORDER BY tanggal DESC, id DESC LIMIT $offset, $limit";
$galeri = mysqli_query($conn, $query);

// Ambil semua kategori
$kategori_list = mysqli_query($conn, "SELECT DISTINCT kategori FROM galeri WHERE kategori IS NOT NULL ORDER BY kategori ASC");

// Jika ada ID untuk diedit
$edit_data = null;
if(isset($_GET['edit'])){
    $id = (int)$_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM galeri WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($query_edit);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - KODIM 0403/OKU</title>
    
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

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--tni-gold);
        }

        .form-header h3 {
            font-weight: 700;
            color: var(--tni-dark);
            margin: 0;
        }

        .form-header i {
            color: var(--tni-red);
            margin-right: 10px;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--tni-green), #008755);
            color: white;
            border: none;
            padding: 0.8rem 2.5rem;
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

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            background: #5a6268;
            color: white;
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

        .btn-add {
            background: var(--tni-green);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            background: #008755;
            transform: scale(1.05);
            color: white;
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
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit:hover {
            background: #138496;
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
        }

        /* PREVIEW */
        .preview-image {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--tni-gold);
        }

        .preview-video {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--tni-red);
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

        /* FILTER BUTTON */
        .filter-btn {
            background: white;
            border: 1px solid #dee2e6;
            color: var(--tni-dark);
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .filter-btn:hover {
            background: var(--tni-green);
            color: white;
        }

        .filter-btn.active {
            background: var(--tni-green);
            color: white;
            border-color: var(--tni-green);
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
        <a href="galeri.php" class="active">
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
        <a href="kontak.php">
            <i class="fas fa-envelope"></i>
            <span>Pesan Kontak</span>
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
            <i class="fas fa-images"></i> Kelola <span>Galeri</span>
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

    <!-- FORM TAMBAH/EDIT GALERI -->
    <div class="form-card">
        <div class="form-header">
            <h3>
                <i class="fas fa-<?= $edit_data ? 'edit' : 'plus-circle' ?>"></i>
                <?= $edit_data ? 'Edit Galeri' : 'Tambah Galeri Baru' ?>
            </h3>
            <?php if($edit_data): ?>
                <a href="galeri.php" class="btn-cancel">
                    <i class="fas fa-times"></i> Batal Edit
                </a>
            <?php endif; ?>
        </div>

        <form method="POST" enctype="multipart/form-data" id="formGaleri">
            <?php if($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Galeri</label>
                    <input type="text" class="form-control" name="judul" required 
                           value="<?= $edit_data['judul'] ?? '' ?>" 
                           placeholder="Masukkan judul galeri">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" class="form-control" name="kategori" 
                           value="<?= $edit_data['kategori'] ?? '' ?>" 
                           placeholder="Contoh: Kegiatan, Upacara, Bakti Sosial">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe File</label>
                    <select class="form-select" name="tipe" required id="tipeFile" onchange="changeType()">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="foto" <?= ($edit_data['tipe'] ?? '') == 'foto' ? 'selected' : '' ?>>Foto</option>
                        <option value="video" <?= ($edit_data['tipe'] ?? '') == 'video' ? 'selected' : '' ?>>Video</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">File</label>
                    <input type="file" class="form-control" name="file" id="fileInput" 
                           <?= $edit_data ? '' : 'required' ?>
                           onchange="previewFile()">
                    <small class="text-muted" id="fileInfo">
                        <?php if($edit_data): ?>
                            File lama: <?= $edit_data['file'] ?> (Kosongkan jika tidak ingin mengubah)
                        <?php else: ?>
                            Max: Foto 5MB, Video 50MB
                        <?php endif; ?>
                    </small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi galeri (opsional)"><?= $edit_data['deskripsi'] ?? '' ?></textarea>
            </div>

            <!-- Preview -->
            <div class="row mb-3" id="previewContainer" style="<?= ($edit_data || isset($_FILES['file']['name'])) ? '' : 'display: none;' ?>">
                <div class="col-md-12">
                    <label class="form-label">Preview:</label>
                    <div id="previewArea">
                        <?php if($edit_data): ?>
                            <?php if($edit_data['tipe'] == 'foto'): ?>
                                <img src="../uploads/galeri/<?= $edit_data['file'] ?>" class="preview-image" style="width: 200px; height: 150px;">
                            <?php else: ?>
                                <video src="../uploads/galeri/<?= $edit_data['file'] ?>" class="preview-video" style="width: 200px; height: 150px;" controls></video>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn-submit">
                    <i class="fas fa-<?= $edit_data ? 'save' : 'plus-circle' ?> me-2"></i>
                    <?= $edit_data ? 'Update Galeri' : 'Upload Galeri' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- FILTER SECTION -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="galeri.php" class="filter-btn <?= !$filter_tipe ? 'active' : '' ?> me-2">Semua</a>
            <a href="?tipe=foto" class="filter-btn <?= $filter_tipe == 'foto' ? 'active' : '' ?> me-2"><i class="fas fa-camera me-1"></i>Foto</a>
            <a href="?tipe=video" class="filter-btn <?= $filter_tipe == 'video' ? 'active' : '' ?>"><i class="fas fa-video me-1"></i>Video</a>
        </div>
        <div>
            <span class="text-muted">Total: <?= $total_data ?> item</span>
        </div>
    </div>

    <!-- TABEL DATA GALERI -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover" id="galeriTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Preview</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = $offset + 1;
                    while($row = mysqli_fetch_assoc($galeri)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if($row['tipe'] == 'foto'): ?>
                                <img src="../uploads/galeri/<?= $row['file'] ?>" class="preview-image" alt="Preview">
                            <?php else: ?>
                                <video src="../uploads/galeri/<?= $row['file'] ?>" class="preview-video"></video>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($row['judul']) ?></strong>
                            <?php if($row['deskripsi']): ?>
                                <br><small class="text-muted"><?= htmlspecialchars(substr($row['deskripsi'], 0, 50)) ?>...</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark"><?= htmlspecialchars($row['kategori'] ?? 'Umum') ?></span>
                        </td>
                        <td>
                            <?php if($row['tipe'] == 'foto'): ?>
                                <span class="badge bg-success"><i class="fas fa-camera me-1"></i>Foto</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="fas fa-video me-1"></i>Video</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <i class="far fa-calendar-alt me-1"></i> 
                            <?= tgl_indonesia($row['tanggal']) ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn-edit me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus galeri ini?')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                            <a href="../galeri.php" target="_blank" class="btn-view" title="Lihat di Halaman Publik">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page-1 ?><?= $filter_tipe ? '&tipe='.$filter_tipe : '' ?>">Sebelumnya</a>
                </li>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= $filter_tipe ? '&tipe='.$filter_tipe : '' ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page+1 ?><?= $filter_tipe ? '&tipe='.$filter_tipe : '' ?>">Selanjutnya</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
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

    // Change type handler
    function changeType() {
        const tipe = document.getElementById('tipeFile').value;
        const fileInfo = document.getElementById('fileInfo');
        const fileInput = document.getElementById('fileInput');
        
        if(tipe == 'foto') {
            fileInput.accept = 'image/*';
            fileInfo.innerHTML = 'Format: JPG, PNG, GIF, WEBP. Max: 5MB';
        } else if(tipe == 'video') {
            fileInput.accept = 'video/*';
            fileInfo.innerHTML = 'Format: MP4, AVI, MOV, MKV. Max: 50MB';
        } else {
            fileInput.accept = '';
            fileInfo.innerHTML = 'Pilih tipe file terlebih dahulu';
        }
    }

    // Preview file
    function previewFile() {
        const file = document.getElementById('fileInput').files[0];
        const tipe = document.getElementById('tipeFile').value;
        const previewArea = document.getElementById('previewArea');
        const previewContainer = document.getElementById('previewContainer');
        
        if(file && tipe) {
            const reader = new FileReader();
            reader.onload = function(e) {
                let html = '';
                if(tipe == 'foto') {
                    html = `<img src="${e.target.result}" class="preview-image" style="width: 200px; height: 150px;">`;
                } else {
                    html = `<video src="${e.target.result}" class="preview-video" style="width: 200px; height: 150px;" controls></video>`;
                }
                previewArea.innerHTML = html;
                previewContainer.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }

    // Initialize DataTable
    $(document).ready(function() {
        $('#galeriTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            ordering: true,
            paging: false,
            info: false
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

    // Trigger change on page load if edit mode
    <?php if($edit_data): ?>
    document.addEventListener('DOMContentLoaded', function() {
        changeType();
    });
    <?php endif; ?>
</script>
</body>
</html>