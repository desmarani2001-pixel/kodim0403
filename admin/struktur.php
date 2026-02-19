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

// Proses tambah data
if(isset($_POST['tambah'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pangkat = mysqli_real_escape_string($conn, $_POST['pangkat']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $parent_id = (int)$_POST['parent_id'];
    $level = (int)$_POST['level'];
    $urutan = (int)$_POST['urutan'];
    
    $query = "INSERT INTO struktur_organisasi (nama, pangkat, jabatan, nip, parent_id, level, urutan) 
              VALUES ('$nama', '$pangkat', '$jabatan', '$nip', $parent_id, $level, $urutan)";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Data struktur berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan data: " . mysqli_error($conn);
    }
    header("Location: struktur.php");
    exit();
}

// Proses edit data
if(isset($_POST['edit'])){
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pangkat = mysqli_real_escape_string($conn, $_POST['pangkat']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $parent_id = (int)$_POST['parent_id'];
    $level = (int)$_POST['level'];
    $urutan = (int)$_POST['urutan'];
    
    $query = "UPDATE struktur_organisasi SET 
              nama='$nama', 
              pangkat='$pangkat', 
              jabatan='$jabatan', 
              nip='$nip', 
              parent_id=$parent_id, 
              level=$level, 
              urutan=$urutan 
              WHERE id=$id";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Data struktur berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate data: " . mysqli_error($conn);
    }
    header("Location: struktur.php");
    exit();
}

// Proses hapus data
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    
    // Cek apakah data ini memiliki anak (parent_id)
    $cek_anak = mysqli_query($conn, "SELECT COUNT(*) as total FROM struktur_organisasi WHERE parent_id=$id");
    $anak = mysqli_fetch_assoc($cek_anak);
    
    if($anak['total'] > 0){
        $_SESSION['error'] = "Tidak dapat menghapus data ini karena masih memiliki bawahan!";
    } else {
        $query = "DELETE FROM struktur_organisasi WHERE id=$id";
        if(mysqli_query($conn, $query)){
            $_SESSION['success'] = "Data struktur berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data: " . mysqli_error($conn);
        }
    }
    header("Location: struktur.php");
    exit();
}

// Ambil semua data struktur untuk ditampilkan di tabel
$query = "SELECT * FROM struktur_organisasi ORDER BY level, urutan";
$struktur = mysqli_query($conn, $query);

// Ambil data untuk dropdown parent
$parent_options = mysqli_query($conn, "SELECT id, nama, jabatan FROM struktur_organisasi ORDER BY level, urutan");

// Jika ada ID untuk diedit
$edit_data = null;
if(isset($_GET['edit'])){
    $id = (int)$_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM struktur_organisasi WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($query_edit);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Struktur Organisasi - KODIM 0403/OKU</title>
    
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

        .level-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .level-1 {
            background: rgba(255,215,0,0.2);
            color: #856404;
            border: 1px solid #ffd700;
        }

        .level-2 {
            background: rgba(0,103,71,0.1);
            color: var(--tni-green);
            border: 1px solid var(--tni-green);
        }

        .level-3 {
            background: rgba(23,162,184,0.1);
            color: #17a2b8;
            border: 1px solid #17a2b8;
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

        /* PREVIEW CARD */
        .preview-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1rem;
            margin-top: 1rem;
            border: 1px dashed var(--tni-gold);
        }

        .preview-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        .preview-content {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 0.5rem;
            border-radius: 10px;
        }

        .preview-avatar {
            width: 40px;
            height: 40px;
            background: var(--tni-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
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

        /* ORGANIZATION PREVIEW */
        .org-preview {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-top: 2rem;
            border: 1px solid var(--tni-gold);
        }

        .org-preview-title {
            color: var(--tni-dark);
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mini-tree {
            font-size: 0.9rem;
        }

        .mini-tree ul {
            list-style: none;
            padding-left: 20px;
        }

        .mini-tree li {
            margin: 5px 0;
            padding: 3px 0;
            border-left: 2px solid var(--tni-gold);
            padding-left: 10px;
        }

        .mini-tree .level-1 {
            font-weight: 700;
            color: var(--tni-dark);
        }

        .mini-tree .level-2 {
            color: var(--tni-green);
        }

        .mini-tree .level-3 {
            color: #6c757d;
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
        <a href="struktur.php" class="active">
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
            <i class="fas fa-sitemap"></i> Kelola <span>Struktur Organisasi</span>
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

    <!-- FORM TAMBAH/EDIT STRUKTUR -->
    <div class="form-card">
        <div class="form-header">
            <h3>
                <i class="fas fa-<?= $edit_data ? 'edit' : 'plus-circle' ?>"></i>
                <?= $edit_data ? 'Edit Data Struktur' : 'Tambah Data Struktur Baru' ?>
            </h3>
            <?php if($edit_data): ?>
                <a href="struktur.php" class="btn-cancel">
                    <i class="fas fa-times"></i> Batal Edit
                </a>
            <?php endif; ?>
        </div>

        <form method="POST" id="formStruktur">
            <?php if($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required 
                           value="<?= $edit_data['nama'] ?? '' ?>" 
                           placeholder="Contoh: Letkol Arh Yusuf Winarno S.I.P M.HAN"
                           onkeyup="updatePreview()">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pangkat</label>
                    <input type="text" class="form-control" name="pangkat" required 
                           value="<?= $edit_data['pangkat'] ?? '' ?>" 
                           placeholder="Contoh: Letnan Kolonel Arh, Mayor Inf, Kapten Inf"
                           onkeyup="updatePreview()">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" class="form-control" name="jabatan" required 
                           value="<?= $edit_data['jabatan'] ?? '' ?>" 
                           placeholder="Contoh: Komandan Kodim, Pasi Intel, Danramil"
                           onkeyup="updatePreview()">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" class="form-control" name="nip" 
                           value="<?= $edit_data['nip'] ?? '' ?>" 
                           placeholder="Nomor Induk Pegawai">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Level</label>
                    <select class="form-select" name="level" required onchange="updatePreview()">
                        <option value="">-- Pilih Level --</option>
                        <option value="1" <?= ($edit_data['level'] ?? '') == 1 ? 'selected' : '' ?>>Level 1 - Pimpinan Tertinggi (Dandim)</option>
                        <option value="2" <?= ($edit_data['level'] ?? '') == 2 ? 'selected' : '' ?>>Level 2 - Wakil/Kasdim</option>
                        <option value="3" <?= ($edit_data['level'] ?? '') == 3 ? 'selected' : '' ?>>Level 3 - Staf/Danramil</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Parent/Atasan</label>
                    <select class="form-select" name="parent_id">
                        <option value="0">-- Tidak Ada (Pimpinan Tertinggi) --</option>
                        <?php 
                        mysqli_data_seek($parent_options, 0);
                        while($parent = mysqli_fetch_assoc($parent_options)): 
                            // Jangan tampilkan diri sendiri sebagai parent
                            if($edit_data && $parent['id'] == $edit_data['id']) continue;
                        ?>
                            <option value="<?= $parent['id'] ?>" 
                                <?= ($edit_data['parent_id'] ?? '') == $parent['id'] ? 'selected' : '' ?>>
                                <?= $parent['jabatan'] ?> - <?= $parent['nama'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <small class="text-muted">Pilih atasan langsung (jika ada)</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" class="form-control" name="urutan" required 
                           value="<?= $edit_data['urutan'] ?? '1' ?>" min="1">
                    <small class="text-muted">Semakin kecil angka, semakin atas tampilannya</small>
                </div>
            </div>

            <!-- Preview Card (Sesuai dengan tampilan di halaman struktur) -->
            <div class="preview-card">
                <div class="preview-title">
                    <i class="fas fa-eye me-2"></i>Preview Tampilan di Halaman Struktur
                </div>
                <div class="preview-content" id="previewContent">
                    <div class="preview-avatar">
                        <i class="fas fa-user-shield" id="previewIcon"></i>
                    </div>
                    <div>
                        <strong id="previewNama"><?= $edit_data['nama'] ?? 'Nama Lengkap' ?></strong><br>
                        <small id="previewPangkat"><?= $edit_data['pangkat'] ?? 'Pangkat' ?></small><br>
                        <small class="text-muted" id="previewJabatan"><?= $edit_data['jabatan'] ?? 'Jabatan' ?></small>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn-submit">
                    <i class="fas fa-<?= $edit_data ? 'save' : 'plus-circle' ?> me-2"></i>
                    <?= $edit_data ? 'Update Data' : 'Simpan Data' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- TABEL DATA STRUKTUR -->
    <div class="table-card">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i>
                Daftar Struktur Organisasi
            </div>
            <div>
                <a href="../struktur.php" target="_blank" class="btn-view me-2">
                    <i class="fas fa-external-link-alt"></i> Lihat Halaman Publik
                </a>
                <a href="#tambah" class="btn-add" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="strukturTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Pangkat</th>
                        <th>Jabatan</th>
                        <th>NIP</th>
                        <th>Level</th>
                        <th>Atasan</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    mysqli_data_seek($struktur, 0);
                    while($row = mysqli_fetch_assoc($struktur)):
                        // Cari nama atasan
                        $atasan = '-';
                        if($row['parent_id'] > 0){
                            $q_atasan = mysqli_query($conn, "SELECT nama, jabatan FROM struktur_organisasi WHERE id=" . $row['parent_id']);
                            if($q_atasan && mysqli_num_rows($q_atasan) > 0){
                                $a = mysqli_fetch_assoc($q_atasan);
                                $atasan = $a['jabatan'] . ' - ' . $a['nama'];
                            }
                        }
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($row['pangkat']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                        <td>
                            <?php if($row['level'] == 1): ?>
                                <span class="level-badge level-1">Level 1 - Pimpinan</span>
                            <?php elseif($row['level'] == 2): ?>
                                <span class="level-badge level-2">Level 2 - Wakil</span>
                            <?php else: ?>
                                <span class="level-badge level-3">Level 3 - Staf</span>
                            <?php endif; ?>
                        </td>
                        <td><small><?= $atasan ?></small></td>
                        <td><?= $row['urutan'] ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn-edit me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PREVIEW STRUKTUR ORGANISASI -->
    <div class="org-preview">
        <div class="org-preview-title">
            <i class="fas fa-eye" style="color: var(--tni-red);"></i>
            Preview Struktur Organisasi (Seperti di Halaman Publik)
        </div>
        <div class="mini-tree">
            <?php
            // Ambil semua data untuk preview
            $all_data = [];
            $q_all = mysqli_query($conn, "SELECT * FROM struktur_organisasi ORDER BY level, urutan");
            while($r = mysqli_fetch_assoc($q_all)){
                $all_data[] = $r;
            }
            
            // Tampilkan tree sederhana
            foreach($all_data as $item){
                if($item['level'] == 1){
                    echo '<div class="level-1">▶ ' . htmlspecialchars($item['jabatan']) . ': ' . htmlspecialchars($item['nama']) . '</div>';
                    
                    // Cari anak level 2
                    foreach($all_data as $child){
                        if($child['parent_id'] == $item['id'] && $child['level'] == 2){
                            echo '<div class="level-2" style="margin-left: 20px;">└─ ' . htmlspecialchars($child['jabatan']) . ': ' . htmlspecialchars($child['nama']) . '</div>';
                            
                            // Cari anak level 3 dari level 2 ini
                            foreach($all_data as $grandchild){
                                if($grandchild['parent_id'] == $child['id'] && $grandchild['level'] == 3){
                                    echo '<div class="level-3" style="margin-left: 40px;">&nbsp;&nbsp;&nbsp;└─ ' . htmlspecialchars($grandchild['jabatan']) . ': ' . htmlspecialchars($grandchild['nama']) . '</div>';
                                }
                            }
                        }
                    }
                }
            }
            ?>
        </div>
    </div>

    <!-- Informasi Struktur Level -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle me-2" style="color: var(--tni-red);"></i>
                        Informasi Level Struktur
                    </h5>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <span class="level-badge level-1 me-2">Level 1</span>
                                <span>Pimpinan Tertinggi (Dandim)</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <span class="level-badge level-2 me-2">Level 2</span>
                                <span>Wakil / Kasdim</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <span class="level-badge level-3 me-2">Level 3</span>
                                <span>Staf / Pasi / Danramil</span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted mb-0">
                        <i class="fas fa-lightbulb me-2" style="color: var(--tni-gold);"></i>
                        Data yang Anda input di sini akan langsung tampil di halaman publik struktur.php
                    </p>
                </div>
            </div>
        </div>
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

    // Initialize DataTable
    $(document).ready(function() {
        $('#strukturTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            order: [[5, 'asc'], [7, 'asc']] // Sort by level then urutan
        });
    });

    // Update Preview
    function updatePreview() {
        const nama = document.querySelector('input[name="nama"]').value || 'Nama Lengkap';
        const pangkat = document.querySelector('input[name="pangkat"]').value || 'Pangkat';
        const jabatan = document.querySelector('input[name="jabatan"]').value || 'Jabatan';
        const level = document.querySelector('select[name="level"]').value;
        
        document.getElementById('previewNama').textContent = nama;
        document.getElementById('previewPangkat').textContent = pangkat;
        document.getElementById('previewJabatan').textContent = jabatan;
        
        // Ganti icon berdasarkan level
        const icon = document.getElementById('previewIcon');
        if(level == 1) {
            icon.className = 'fas fa-user-shield';
        } else if(level == 2) {
            icon.className = 'fas fa-user-tie';
        } else {
            icon.className = 'fas fa-user';
        }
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

    // Validasi form sebelum submit
    document.getElementById('formStruktur')?.addEventListener('submit', function(e) {
        const level = document.querySelector('select[name="level"]').value;
        const parent = document.querySelector('select[name="parent_id"]').value;
        
        if(level == 1 && parent != 0) {
            if(!confirm('Level 1 (Pimpinan Tertinggi) seharusnya tidak memiliki atasan. Lanjutkan?')) {
                e.preventDefault();
            }
        }
        
        if(level == 2 && parent == 0) {
            if(!confirm('Level 2 (Wakil) seharusnya memiliki atasan (Dandim). Lanjutkan?')) {
                e.preventDefault();
            }
        }
    });
</script>
</body>
</html>