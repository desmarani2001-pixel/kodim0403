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

// Ambil daftar kategori dari database
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori_berita ORDER BY nama_kategori ASC");

// Proses simpan berita
if(isset($_POST['simpan'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    
    // Upload gambar
    $gambar = '';
    if($_FILES['gambar']['name']){
        $target_dir = "../uploads/berita/";
        
        // Buat folder jika belum ada
        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        
        // Generate nama file unik untuk menghindari duplikasi
        $file_extension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        $target_file = $target_dir . $gambar;
        
        // Validasi file gambar
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if(in_array($file_extension, $allowed_types)){
            if($_FILES['gambar']['size'] <= $max_size){
                if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)){
                    // Upload sukses
                } else {
                    $error = "Gagal upload gambar! Error: " . $_FILES['gambar']['error'];
                    $gambar = '';
                }
            } else {
                $error = "Ukuran gambar maksimal 2MB!";
                $gambar = '';
            }
        } else {
            $error = "Format gambar harus JPG, JPEG, PNG, GIF, atau WEBP!";
            $gambar = '';
        }
    }
    
    // Generate slug dari judul
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));
    if(empty($slug)) $slug = 'berita-' . time();
    
    // Query insert
    $query = "INSERT INTO berita (judul, slug, isi, gambar, kategori, penulis, status, tanggal) 
              VALUES ('$judul', '$slug', '$isi', '$gambar', '$kategori', '$penulis', '$status', NOW())";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Berita berhasil ditambahkan!";
        header("Location: berita.php");
        exit();
    } else {
        $error = "Gagal menambahkan berita: " . mysqli_error($conn);
    }
}

// Ambil daftar penulis dari tabel admin
$penulis_query = mysqli_query($conn, "SELECT nama_lengkap FROM admin ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Summernote WYSIWYG Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    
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

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateX(-3px);
            color: white;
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

        .btn-reset {
            background: var(--tni-red);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 10px;
        }

        .btn-reset:hover {
            background: #8b1a1a;
            transform: translateY(-2px);
        }

        /* FORM ELEMENTS */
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

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 0.7rem 1rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--tni-green);
            box-shadow: 0 0 0 4px rgba(0,103,71,0.1);
            outline: none;
        }

        .form-text {
            color: #6c757d;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        /* IMAGE PREVIEW */
        .image-preview {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 15px;
            border: 2px dashed #dee2e6;
            text-align: center;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
        }

        /* ALERT */
        .alert {
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            border-left: 5px solid;
        }

        .alert-danger {
            background: rgba(178,34,52,0.1);
            border-color: var(--tni-red);
            color: var(--tni-red);
        }

        .alert i {
            margin-right: 10px;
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
        <a href="berita.php" class="active">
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
            <i class="fas fa-plus-circle"></i> Tambah <span>Berita</span>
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

    <!-- FORM CARD -->
    <div class="form-card">
        <div class="form-header">
            <h3>
                <i class="fas fa-edit"></i>
                Form Tambah Berita Baru
            </h3>
            <a href="berita.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Error Alert -->
        <?php if(isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col-md-8">
                    <!-- Judul Berita -->
                    <div class="mb-4">
                        <label class="form-label required">
                            <i class="fas fa-heading"></i> Judul Berita
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="judul" 
                               placeholder="Masukkan judul berita" 
                               required
                               maxlength="255">
                        <div class="form-text">Maksimal 255 karakter, akan digunakan untuk URL (slug)</div>
                    </div>

                    <!-- Isi Berita -->
                    <div class="mb-4">
                        <label class="form-label required">
                            <i class="fas fa-paragraph"></i> Isi Berita
                        </label>
                        <textarea name="isi" 
                                  id="summernote" 
                                  class="form-control" 
                                  rows="15" 
                                  required></textarea>
                        <div class="form-text">Tulis berita lengkap dengan format yang diinginkan</div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-4">
                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="form-label required">
                            <i class="fas fa-tag"></i> Kategori
                        </label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($kategori = mysqli_fetch_assoc($kategori_query)): ?>
                                <option value="<?= $kategori['nama_kategori'] ?>">
                                    <?= $kategori['nama_kategori'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Penulis -->
                    <div class="mb-4">
                        <label class="form-label required">
                            <i class="fas fa-user-edit"></i> Penulis
                        </label>
                        <select name="penulis" class="form-select" required>
                            <option value="">-- Pilih Penulis --</option>
                            <?php 
                            mysqli_data_seek($penulis_query, 0);
                            while($penulis = mysqli_fetch_assoc($penulis_query)): 
                            ?>
                                <option value="<?= $penulis['nama_lengkap'] ?>" 
                                    <?= ($penulis['nama_lengkap'] == $admin['nama_lengkap']) ? 'selected' : '' ?>>
                                    <?= $penulis['nama_lengkap'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="form-label required">
                            <i class="fas fa-toggle-on"></i> Status
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="publish">Publish (Langsung Tayang)</option>
                            <option value="draft">Draft (Simpan Konsep)</option>
                        </select>
                        <div class="form-text">Pilih "Draft" jika ingin menyimpan sementara</div>
                    </div>

                    <!-- Upload Gambar -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-image"></i> Gambar Thumbnail
                        </label>
                        <input type="file" 
                               class="form-control" 
                               name="gambar" 
                               accept="image/jpeg,image/png,image/gif,image/webp"
                               onchange="previewImage(this)">
                        <div class="form-text">Format: JPG, PNG, GIF, WEBP (Maks. 2MB)</div>
                        
                        <!-- Preview Gambar -->
                        <div class="image-preview" id="imagePreview" style="display: none;">
                            <img src="#" alt="Preview" id="previewImg">
                        </div>
                    </div>

                    <!-- Info Tambahan -->
                    <div class="mb-4">
                        <div class="alert alert-info" style="background: rgba(0,103,71,0.05); border-color: var(--tni-green); color: var(--tni-dark);">
                            <i class="fas fa-info-circle me-2" style="color: var(--tni-green);"></i>
                            <strong>Informasi:</strong><br>
                            <small>- Tanggal publikasi akan diisi otomatis<br>
                            - Judul akan dibuat slug untuk URL otomatis<br>
                            - Gambar tidak wajib diisi</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="text-end mt-4 pt-3 border-top">
                <button type="reset" class="btn-reset">
                    <i class="fas fa-undo me-2"></i>Reset
                </button>
                <button type="submit" name="simpan" class="btn-submit">
                    <i class="fas fa-save me-2"></i>Simpan Berita
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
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

    // Summernote WYSIWYG Editor
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'italic', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            placeholder: 'Tulis isi berita di sini...',
            lang: 'id-ID'
        });
    });

    // Preview Image
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }

    // Auto-hide alert after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // Validate form before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const judul = document.querySelector('input[name="judul"]').value;
        const isi = $('#summernote').summernote('code');
        const kategori = document.querySelector('select[name="kategori"]').value;
        
        if (!judul.trim()) {
            e.preventDefault();
            alert('Judul berita harus diisi!');
            return false;
        }
        
        if (!isi.trim() || isi === '<p><br></p>') {
            e.preventDefault();
            alert('Isi berita harus diisi!');
            return false;
        }
        
        if (!kategori) {
            e.preventDefault();
            alert('Kategori harus dipilih!');
            return false;
        }
    });
</script>
</body>
</html>