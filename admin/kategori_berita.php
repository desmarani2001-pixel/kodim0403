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

// Proses tambah kategori
if(isset($_POST['tambah'])){
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_kategori)));
    
    $query = "INSERT INTO kategori_berita (nama_kategori, slug) VALUES ('$nama_kategori', '$slug')";
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Kategori berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan kategori: " . mysqli_error($conn);
    }
    header("Location: kategori_berita.php");
    exit();
}

// Proses edit kategori
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_kategori)));
    
    $query = "UPDATE kategori_berita SET nama_kategori='$nama_kategori', slug='$slug' WHERE id='$id'";
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Kategori berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate kategori: " . mysqli_error($conn);
    }
    header("Location: kategori_berita.php");
    exit();
}

// Proses hapus kategori
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    
    // Cek apakah kategori masih digunakan di berita
    $cek = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE id_kategori='$id'");

    $hasil = mysqli_fetch_assoc($cek);
    
    if($hasil['total'] > 0){
        $_SESSION['error'] = "Kategori tidak dapat dihapus karena masih digunakan oleh " . $hasil['total'] . " berita!";
    } else {
        $query = "DELETE FROM kategori_berita WHERE id='$id'";
        if(mysqli_query($conn, $query)){
            $_SESSION['success'] = "Kategori berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus kategori: " . mysqli_error($conn);
        }
    }
    header("Location: kategori_berita.php");
    exit();
}

// Ambil semua kategori
$kategori = mysqli_query($conn, "SELECT k.*, 
    (SELECT COUNT(*) FROM berita WHERE id_kategori = k.id) as jumlah_berita
 
    FROM kategori_berita k 
    ORDER BY k.nama_kategori ASC");

// Hitung total kategori
$total_kategori = mysqli_num_rows($kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Berita - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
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

        /* CARDS */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--tni-gray);
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--tni-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--tni-red);
        }

        /* BUTTONS */
        .btn-add {
            background: var(--tni-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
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
            padding: 0.4rem 1rem;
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
            color: white;
        }

        .btn-delete {
            background: var(--tni-red);
            color: white;
            border: none;
            padding: 0.4rem 1rem;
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
            color: white;
        }

        /* TABLE */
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

        .badge-count {
            background: var(--tni-green);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* STAT CARDS */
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
            border: 1px solid rgba(0,103,71,0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--tni-green), #008755);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--tni-dark);
        }

        /* MODAL */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--tni-dark), #0f1a2c);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 1.5rem;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 2px solid var(--tni-gray);
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 2px solid var(--tni-gray);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--tni-green);
            box-shadow: 0 0 0 0.2rem rgba(0,103,71,0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--tni-dark);
            margin-bottom: 0.5rem;
        }

        /* ALERT */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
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
        }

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
        <img src="../assets/images/tugas.png" alt="Logo KODIM 0403/OKU">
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
        <a href="kategori_berita.php" class="active">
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
            Kategori <span>Berita</span>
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

    <!-- ALERT NOTIFICATIONS -->
    <?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); endif; ?>

    <!-- STATISTICS CARDS -->
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-label">Total Kategori</div>
            <div class="stat-number"><?= $total_kategori ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-label">Total Berita</div>
            <div class="stat-number">
                <?php 
                $total_berita = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM berita"))['total'];
                echo $total_berita;
                ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-label">Rata-rata/Berita</div>
            <div class="stat-number">
                <?= $total_kategori > 0 ? round($total_berita / $total_kategori, 1) : 0 ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <div class="stat-label">Kategori Aktif</div>
            <div class="stat-number">
                <?php 
                $aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_kategori) as total FROM berita"))['total'];
                echo $aktif;
                ?>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT CARD -->
    <div class="content-card">
        <div class="card-header-custom">
            <div class="card-title">
                <i class="fas fa-list"></i>
                Daftar Kategori Berita
            </div>
            <button type="button" class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Kategori
            </button>
        </div>

        <!-- TABLE KATEGORI -->
        <div class="table-responsive">
            <table id="tableKategori" class="table table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th width="120">Jumlah Berita</th>
                        <th width="200">Tanggal Dibuat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($kategori)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama_kategori']) ?></strong>
                        </td>
                        <td>
                            <code><?= htmlspecialchars($row['slug']) ?></code>
                        </td>
                        <td>
                            <span class="badge-count"><?= $row['jumlah_berita'] ?> Berita</span>
                        </td>
                        <td>
                            <i class="far fa-calendar-alt me-1"></i>
                            <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                        </td>
                        <td>
                            <button type="button" class="btn-edit me-1" 
                                    onclick="editKategori(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_kategori']) ?>')"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="?hapus=<?= $row['id'] ?>" 
                               class="btn-delete"
                               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- INFORMASI KATEGORI -->
    <div class="content-card">
        <div class="card-header-custom">
            <div class="card-title">
                <i class="fas fa-info-circle"></i>
                Informasi Kategori
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb me-2"></i> Tips Penggunaan Kategori:</h6>
                    <ul class="mb-0 mt-2">
                        <li>Gunakan nama kategori yang singkat dan jelas</li>
                        <li>Maksimal 3-4 kata untuk nama kategori</li>
                        <li>Hindari penggunaan karakter khusus</li>
                        <li>Slug akan dibuat otomatis dari nama kategori</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i> Perhatian:</h6>
                    <ul class="mb-0 mt-2">
                        <li>Kategori yang memiliki berita tidak dapat dihapus</li>
                        <li>Ubah dulu berita ke kategori lain sebelum menghapus</li>
                        <li>Pastikan tidak ada duplikasi nama kategori</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" 
                               placeholder="Contoh: Kegiatan TNI" required>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Slug akan dibuat otomatis dari nama kategori
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn-add">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Edit Kategori
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="edit_nama" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn-add">
                        <i class="fas fa-save me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#tableKategori').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    });

    // Toggle Sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // Function to fill edit modal
    function editKategori(id, nama) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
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
</script>

</body>
</html>