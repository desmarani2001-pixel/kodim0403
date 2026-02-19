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

// Fungsi untuk mengecek apakah kolom ada di tabel
function columnExists($conn, $table, $column) {
    $result = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE '$column'");
    return $result && mysqli_num_rows($result) > 0;
}

// Fungsi untuk mengecek apakah tabel ada
function tableExists($conn, $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    return $result && mysqli_num_rows($result) > 0;
}

// Fungsi untuk membuat tabel sejarah jika belum ada
function createSejarahTable($conn) {
    $query = "CREATE TABLE IF NOT EXISTS sejarah (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tahun VARCHAR(10) NOT NULL,
        judul VARCHAR(255) NOT NULL,
        deskripsi TEXT,
        urutan INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    return mysqli_query($conn, $query);
}

// Fungsi untuk membuat tabel misi jika belum ada
function createMisiTable($conn) {
    $query = "CREATE TABLE IF NOT EXISTS misi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        deskripsi TEXT NOT NULL,
        urutan INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    return mysqli_query($conn, $query);
}

// Fungsi untuk membuat tabel tautan_penting jika belum ada
function createTautanTable($conn) {
    $query = "CREATE TABLE IF NOT EXISTS tautan_penting (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        link VARCHAR(255) NOT NULL,
        ikon VARCHAR(50) DEFAULT 'fas fa-link',
        urutan INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    return mysqli_query($conn, $query);
}

// Pastikan tabel-tabel yang diperlukan sudah ada
createSejarahTable($conn);
createMisiTable($conn);
createTautanTable($conn);

// Proses update profil website
if(isset($_POST['update_profil'])){
    $nama_website = mysqli_real_escape_string($conn, $_POST['nama_website']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $facebook = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    $youtube = mysqli_real_escape_string($conn, $_POST['youtube']);
    $twitter = mysqli_real_escape_string($conn, $_POST['twitter']);
    $tentang = mysqli_real_escape_string($conn, $_POST['tentang']);
    
    // Upload logo
    $logo = '';
    if($_FILES['logo']['name']){
        $target_dir = "../uploads/logo/";
        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        
        if(in_array($file_extension, $allowed_types)){
            $logo = 'logo_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $logo;
            
            if(move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)){
                // Hapus logo lama jika ada
                $old_logo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT logo FROM pengaturan WHERE id=1"))['logo'];
                if($old_logo && file_exists("../uploads/logo/" . $old_logo)){
                    unlink("../uploads/logo/" . $old_logo);
                }
            } else {
                $error = "Gagal upload logo!";
                $logo = '';
            }
        } else {
            $error = "Format logo harus JPG, JPEG, PNG, GIF, WEBP, atau SVG!";
            $logo = '';
        }
    }
    
    // Upload favicon
    $favicon = '';
    if($_FILES['favicon']['name']){
        $target_dir = "../uploads/logo/";
        $file_extension = strtolower(pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['ico', 'png', 'jpg', 'jpeg', 'gif'];
        
        if(in_array($file_extension, $allowed_types)){
            $favicon = 'favicon_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $favicon;
            
            if(move_uploaded_file($_FILES['favicon']['tmp_name'], $target_file)){
                // Hapus favicon lama
                $old_favicon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT favicon FROM pengaturan WHERE id=1"))['favicon'];
                if($old_favicon && file_exists("../uploads/logo/" . $old_favicon)){
                    unlink("../uploads/logo/" . $old_favicon);
                }
            }
        }
    }
    
    // Bangun query update
    $update_fields = "nama_website='$nama_website', alamat='$alamat', telepon='$telepon', email='$email', 
                      facebook='$facebook', instagram='$instagram', youtube='$youtube', twitter='$twitter',
                      tentang='$tentang'";
    
    if($logo){
        $update_fields .= ", logo='$logo'";
    }
    if($favicon){
        $update_fields .= ", favicon='$favicon'";
    }
    
    $query = "UPDATE pengaturan SET $update_fields WHERE id=1";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Profil website berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui profil: " . mysqli_error($conn);
    }
    header("Location: profil.php");
    exit();
}

// Proses update sejarah
if(isset($_POST['update_sejarah'])){
    $id = (int)$_POST['id'];
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Pastikan tabel sejarah ada
    createSejarahTable($conn);
    
    if($id > 0){
        $query = "UPDATE sejarah SET tahun='$tahun', judul='$judul', deskripsi='$deskripsi' WHERE id=$id";
    } else {
        // Cek apakah kolom urutan ada
        if(columnExists($conn, 'sejarah', 'urutan')) {
            $result = mysqli_query($conn, "SELECT MAX(urutan) as max FROM sejarah");
            $row = mysqli_fetch_assoc($result);
            $last_urutan = ($row['max'] ?? 0) + 1;
            $query = "INSERT INTO sejarah (tahun, judul, deskripsi, urutan) VALUES ('$tahun', '$judul', '$deskripsi', $last_urutan)";
        } else {
            $query = "INSERT INTO sejarah (tahun, judul, deskripsi) VALUES ('$tahun', '$judul', '$deskripsi')";
        }
    }
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Data sejarah berhasil disimpan!";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data sejarah: " . mysqli_error($conn);
    }
    header("Location: profil.php");
    exit();
}

// Proses hapus sejarah
if(isset($_GET['hapus_sejarah'])){
    $id = (int)$_GET['hapus_sejarah'];
    $query = "DELETE FROM sejarah WHERE id=$id";
    
    if(mysqli_query($conn, $query)){
        $_SESSION['success'] = "Data sejarah berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data sejarah: " . mysqli_error($conn);
    }
    header("Location: profil.php");
    exit();
}

// Proses update visi misi
if(isset($_POST['update_visi_misi'])){
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    
    // Pastikan tabel misi ada
    createMisiTable($conn);
    
    // Hapus misi lama
    mysqli_query($conn, "DELETE FROM misi");
    
    // Insert misi baru
    if(isset($_POST['misi']) && is_array($_POST['misi'])){
        $urutan = 1;
        foreach($_POST['misi'] as $misi_item){
            $misi = mysqli_real_escape_string($conn, $misi_item);
            if(!empty($misi)){
                // Cek apakah kolom urutan ada
                if(columnExists($conn, 'misi', 'urutan')) {
                    mysqli_query($conn, "INSERT INTO misi (deskripsi, urutan) VALUES ('$misi', $urutan)");
                } else {
                    mysqli_query($conn, "INSERT INTO misi (deskripsi) VALUES ('$misi')");
                }
                $urutan++;
            }
        }
    }
    
    // Update visi di pengaturan
    mysqli_query($conn, "UPDATE pengaturan SET visi='$visi' WHERE id=1");
    
    $_SESSION['success'] = "Visi & Misi berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update tugas fungsi
if(isset($_POST['update_tugas'])){
    $tugas = mysqli_real_escape_string($conn, $_POST['tugas']);
    
    mysqli_query($conn, "UPDATE pengaturan SET tugas='$tugas' WHERE id=1");
    
    $_SESSION['success'] = "Tugas & Fungsi berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update nilai-nilai
if(isset($_POST['update_nilai'])){
    $nilai = mysqli_real_escape_string($conn, $_POST['nilai']);
    
    mysqli_query($conn, "UPDATE pengaturan SET nilai='$nilai' WHERE id=1");
    
    $_SESSION['success'] = "Nilai-nilai berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update motto
if(isset($_POST['update_motto'])){
    $motto = mysqli_real_escape_string($conn, $_POST['motto']);
    
    mysqli_query($conn, "UPDATE pengaturan SET motto='$motto' WHERE id=1");
    
    $_SESSION['success'] = "Motto berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update kontak darurat
if(isset($_POST['update_kontak_darurat'])){
    $kontak_darurat = mysqli_real_escape_string($conn, $_POST['kontak_darurat']);
    
    mysqli_query($conn, "UPDATE pengaturan SET kontak_darurat='$kontak_darurat' WHERE id=1");
    
    $_SESSION['success'] = "Kontak darurat berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update statistik
if(isset($_POST['update_statistik'])){
    // Hapus statistik lama
    mysqli_query($conn, "DELETE FROM statistik");
    
    // Insert statistik baru
    if(isset($_POST['label']) && is_array($_POST['label'])){
        for($i = 0; $i < count($_POST['label']); $i++){
            $label = mysqli_real_escape_string($conn, $_POST['label'][$i]);
            $nilai = mysqli_real_escape_string($conn, $_POST['nilai'][$i]);
            $ikon = mysqli_real_escape_string($conn, $_POST['ikon'][$i]);
            
            if(!empty($label) && !empty($nilai)){
                mysqli_query($conn, "INSERT INTO statistik (label, nilai, ikon, urutan) VALUES ('$label', '$nilai', '$ikon', $i)");
            }
        }
    }
    
    $_SESSION['success'] = "Statistik berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update program unggulan
if(isset($_POST['update_program'])){
    // Hapus program lama
    mysqli_query($conn, "DELETE FROM program_unggulan");
    
    // Insert program baru
    if(isset($_POST['judul_program']) && is_array($_POST['judul_program'])){
        for($i = 0; $i < count($_POST['judul_program']); $i++){
            $judul = mysqli_real_escape_string($conn, $_POST['judul_program'][$i]);
            $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi_program'][$i]);
            $ikon = mysqli_real_escape_string($conn, $_POST['ikon_program'][$i]);
            
            if(!empty($judul)){
                mysqli_query($conn, "INSERT INTO program_unggulan (judul, deskripsi, ikon, urutan) VALUES ('$judul', '$deskripsi', '$ikon', $i)");
            }
        }
    }
    
    $_SESSION['success'] = "Program unggulan berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update tautan penting
if(isset($_POST['update_tautan'])){
    // Pastikan tabel tautan_penting ada
    createTautanTable($conn);
    
    // Hapus tautan lama
    mysqli_query($conn, "DELETE FROM tautan_penting");
    
    // Insert tautan baru
    if(isset($_POST['nama_tautan']) && is_array($_POST['nama_tautan'])){
        for($i = 0; $i < count($_POST['nama_tautan']); $i++){
            $nama = mysqli_real_escape_string($conn, $_POST['nama_tautan'][$i]);
            $link = mysqli_real_escape_string($conn, $_POST['link_tautan'][$i]);
            $ikon = mysqli_real_escape_string($conn, $_POST['ikon_tautan'][$i]);
            
            if(!empty($nama)){
                // Cek apakah kolom urutan ada
                if(columnExists($conn, 'tautan_penting', 'urutan')) {
                    mysqli_query($conn, "INSERT INTO tautan_penting (nama, link, ikon, urutan) VALUES ('$nama', '$link', '$ikon', $i)");
                } else {
                    mysqli_query($conn, "INSERT INTO tautan_penting (nama, link, ikon) VALUES ('$nama', '$link', '$ikon')");
                }
            }
        }
    }
    
    $_SESSION['success'] = "Tautan penting berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Proses update pengumuman
if(isset($_POST['update_pengumuman'])){
    // Hapus pengumuman lama
    mysqli_query($conn, "DELETE FROM pengumuman");
    
    // Insert pengumuman baru
    if(isset($_POST['judul_pengumuman']) && is_array($_POST['judul_pengumuman'])){
        for($i = 0; $i < count($_POST['judul_pengumuman']); $i++){
            $judul = mysqli_real_escape_string($conn, $_POST['judul_pengumuman'][$i]);
            $isi = mysqli_real_escape_string($conn, $_POST['isi_pengumuman'][$i]);
            $status = isset($_POST['status_pengumuman'][$i]) ? 'aktif' : 'nonaktif';
            
            if(!empty($judul)){
                mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, status, created_at) VALUES ('$judul', '$isi', '$status', NOW())");
            }
        }
    }
    
    $_SESSION['success'] = "Pengumuman berhasil diperbarui!";
    header("Location: profil.php");
    exit();
}

// Ambil data pengaturan
$pengaturan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));

// ========== AMBIL DATA UNTUK TAB ==========
// Data sejarah
$sejarah_query = null;
if(tableExists($conn, 'sejarah')) {
    if(columnExists($conn, 'sejarah', 'urutan')) {
        $sejarah_query = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY urutan ASC");
    } elseif(columnExists($conn, 'sejarah', 'tahun')) {
        $sejarah_query = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY tahun ASC");
    } else {
        $sejarah_query = mysqli_query($conn, "SELECT * FROM sejarah ORDER BY id ASC");
    }
}

// Data misi
$misi_query = null;
if(tableExists($conn, 'misi')) {
    if(columnExists($conn, 'misi', 'urutan')) {
        $misi_query = mysqli_query($conn, "SELECT * FROM misi ORDER BY urutan ASC");
    } else {
        $misi_query = mysqli_query($conn, "SELECT * FROM misi ORDER BY id ASC");
    }
}

// Data statistik
$statistik_query = mysqli_query($conn, "SELECT * FROM statistik ORDER BY urutan ASC");

// Data program unggulan
$program_query = mysqli_query($conn, "SELECT * FROM program_unggulan ORDER BY urutan ASC");

// Data tautan penting
$tautan_query = null;
if(tableExists($conn, 'tautan_penting')) {
    if(columnExists($conn, 'tautan_penting', 'urutan')) {
        $tautan_query = mysqli_query($conn, "SELECT * FROM tautan_penting ORDER BY urutan ASC");
    } else {
        $tautan_query = mysqli_query($conn, "SELECT * FROM tautan_penting ORDER BY id ASC");
    }
}

// Data pengumuman
$pengumuman_query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil Website - KODIM 0403/OKU</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Summernote -->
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
            border-bottom: 3px solid var(--tni-gold);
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
            font-size: 1rem;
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

        .btn-add {
            background: var(--tni-green);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1rem;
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

        /* PREVIEW */
        .preview-logo {
            width: 150px;
            height: 150px;
            object-fit: contain;
            border: 2px solid var(--tni-gold);
            border-radius: 20px;
            padding: 10px;
            background: white;
        }

        .preview-favicon {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        /* TABLE */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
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

        /* NAV TABS */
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
        <a href="kontak.php">
            <i class="fas fa-envelope"></i>
            <span>Pesan Kontak</span>
        </a>
        <a href="statistik.php">
            <i class="fas fa-chart-bar"></i>
            <span>Statistik</span>
        </a>

        <div class="menu-title">Pengaturan</div>
        <a href="profil.php" class="active">
            <i class="fas fa-building"></i>
            <span>Profil Website</span>
        </a>
        <a href="pengaturan.php">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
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
            <i class="fas fa-building"></i> Kelola <span>Profil Website</span>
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

    <!-- NAV TABS -->
    <ul class="nav nav-tabs-custom" id="profilTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="umum-tab" data-bs-toggle="tab" data-bs-target="#umum" type="button" role="tab">
                <i class="fas fa-globe"></i> Informasi Umum
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="sejarah-tab" data-bs-toggle="tab" data-bs-target="#sejarah" type="button" role="tab">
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
            <button class="nav-link" id="nilai-tab" data-bs-toggle="tab" data-bs-target="#nilai" type="button" role="tab">
                <i class="fas fa-star"></i> Nilai-nilai
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="motto-tab" data-bs-toggle="tab" data-bs-target="#motto" type="button" role="tab">
                <i class="fas fa-quote-right"></i> Motto
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="statistik-tab" data-bs-toggle="tab" data-bs-target="#statistik" type="button" role="tab">
                <i class="fas fa-chart-bar"></i> Statistik
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="program-tab" data-bs-toggle="tab" data-bs-target="#program" type="button" role="tab">
                <i class="fas fa-star"></i> Program Unggulan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tautan-tab" data-bs-toggle="tab" data-bs-target="#tautan" type="button" role="tab">
                <i class="fas fa-link"></i> Tautan Penting
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pengumuman-tab" data-bs-toggle="tab" data-bs-target="#pengumuman" type="button" role="tab">
                <i class="fas fa-bullhorn"></i> Pengumuman
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kontak-tab" data-bs-toggle="tab" data-bs-target="#kontak" type="button" role="tab">
                <i class="fas fa-phone-alt"></i> Kontak Darurat
            </button>
        </li>
    </ul>

    <!-- TAB CONTENT -->
    <div class="tab-content" id="profilTabContent">
        <!-- INFORMASI UMUM -->
        <div class="tab-pane fade show active" id="umum" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-globe"></i> Informasi Umum Website</h3>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Website</label>
                                <input type="text" class="form-control" name="nama_website" value="<?= $pengaturan['nama_website'] ?? 'KODIM 0403/OKU' ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3" required><?= $pengaturan['alamat'] ?? 'Jalan Lintas Ahmad Yani KM 6.5, Kelurahan Kemelak Bidung Langit, Kec. Baturaja Timur' ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Telepon</label>
                                    <input type="text" class="form-control" name="telepon" value="<?= $pengaturan['telepon'] ?? '(0735) 321456' ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?= $pengaturan['email'] ?? 'info@kodim0403oku.mil.id' ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Tentang KODIM</label>
                                <textarea class="form-control summernote" name="tentang" rows="5"><?= $pengaturan['tentang'] ?? 'Website Resmi Komando Distrik Militer 0403 Ogan Komering Ulu yang menyajikan informasi terpercaya tentang kegiatan, program, dan pengabdian TNI untuk masyarakat OKU.' ?></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3 text-center">
                                <label class="form-label">Logo Website</label>
                                <div class="mb-3">
                                    <?php if($pengaturan['logo'] && file_exists("../uploads/logo/" . $pengaturan['logo'])): ?>
                                        <img src="../uploads/logo/<?= $pengaturan['logo'] ?>" class="preview-logo mb-2">
                                    <?php else: ?>
                                        <div class="preview-logo d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" class="form-control" name="logo" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, GIF, SVG. Kosongkan jika tidak ingin mengubah</small>
                            </div>
                            
                            <div class="mb-3 text-center">
                                <label class="form-label">Favicon</label>
                                <div class="mb-3">
                                    <?php if($pengaturan['favicon'] && file_exists("../uploads/logo/" . $pengaturan['favicon'])): ?>
                                        <img src="../uploads/logo/<?= $pengaturan['favicon'] ?>" class="preview-favicon">
                                    <?php else: ?>
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                    <?php endif; ?>
                                </div>
                                <input type="file" class="form-control" name="favicon" accept=".ico,.png,.jpg,.jpeg,.gif">
                                <small class="text-muted">Format: ICO, PNG, JPG. Ukuran: 32x32 pixel</small>
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-3">Media Sosial</h5>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><i class="fab fa-facebook text-primary me-1"></i> Facebook</label>
                            <input type="text" class="form-control" name="facebook" value="<?= $pengaturan['facebook'] ?? '' ?>" placeholder="Username">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><i class="fab fa-instagram text-danger me-1"></i> Instagram</label>
                            <input type="text" class="form-control" name="instagram" value="<?= $pengaturan['instagram'] ?? '' ?>" placeholder="@username">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><i class="fab fa-youtube text-danger me-1"></i> YouTube</label>
                            <input type="text" class="form-control" name="youtube" value="<?= $pengaturan['youtube'] ?? '' ?>" placeholder="Channel ID">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><i class="fab fa-twitter text-info me-1"></i> Twitter</label>
                            <input type="text" class="form-control" name="twitter" value="<?= $pengaturan['twitter'] ?? '' ?>" placeholder="@username">
                        </div>
                    </div>
                    
                    <div class="text-end mt-4">
                        <button type="submit" name="update_profil" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SEJARAH -->
        <div class="tab-pane fade" id="sejarah" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-history"></i> Kelola Sejarah</h3>
                </div>

                <!-- Form Tambah/Edit Sejarah -->
                <?php
                $edit_sejarah = null;
                if(isset($_GET['edit_sejarah'])){
                    $id = (int)$_GET['edit_sejarah'];
                    $query_edit = mysqli_query($conn, "SELECT * FROM sejarah WHERE id=$id");
                    $edit_sejarah = mysqli_fetch_assoc($query_edit);
                }
                ?>
                
                <form method="POST" class="mb-4">
                    <?php if($edit_sejarah): ?>
                        <input type="hidden" name="id" value="<?= $edit_sejarah['id'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="id" value="0">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="text" class="form-control" name="tahun" value="<?= $edit_sejarah['tahun'] ?? '' ?>" placeholder="Contoh: 1945" required>
                        </div>
                        <div class="col-md-9 mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" value="<?= $edit_sejarah['judul'] ?? '' ?>" placeholder="Contoh: Awal Berdiri" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3" required><?= $edit_sejarah['deskripsi'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="text-end">
                        <?php if($edit_sejarah): ?>
                            <a href="profil.php#sejarah" class="btn-cancel me-2">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        <?php endif; ?>
                        <button type="submit" name="update_sejarah" class="btn-submit">
                            <i class="fas fa-<?= $edit_sejarah ? 'save' : 'plus-circle' ?> me-2"></i>
                            <?= $edit_sejarah ? 'Update Sejarah' : 'Tambah Sejarah' ?>
                        </button>
                    </div>
                </form>

                <!-- Tabel Sejarah -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if($sejarah_query && mysqli_num_rows($sejarah_query) > 0):
                                while($row = mysqli_fetch_assoc($sejarah_query)): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $row['tahun'] ?? '-' ?></strong></td>
                                <td><?= $row['judul'] ?? '-' ?></td>
                                <td><?= isset($row['deskripsi']) ? substr($row['deskripsi'], 0, 50) : '' ?>...</td>
                                <td>
                                    <a href="?edit_sejarah=<?= $row['id'] ?>#sejarah" class="btn-edit me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?hapus_sejarah=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data sejarah ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data sejarah</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- VISI & MISI -->
        <div class="tab-pane fade" id="visi" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-bullseye"></i> Visi & Misi</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Visi</label>
                        <textarea class="form-control" name="visi" rows="3" required><?= $pengaturan['visi'] ?? '"Terwujudnya KODIM 0403/OKU yang Profesional, Modern, dan Tangguh sebagai Alat Pertahanan Negara di Wilayah Kabupaten Ogan Komering Ulu"' ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Misi</label>
                        <div id="misi-container">
                            <?php 
                            if($misi_query && mysqli_num_rows($misi_query) > 0):
                                while($misi = mysqli_fetch_assoc($misi_query)):
                            ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="misi[]" value="<?= $misi['deskripsi'] ?>" placeholder="Misi KODIM 0403/OKU">
                                <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="misi[]" value="Memelihara dan meningkatkan profesionalisme prajurit" placeholder="Misi KODIM 0403/OKU">
                                <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="misi[]" value="Membangun kekuatan pertahanan yang modern" placeholder="Misi KODIM 0403/OKU">
                                <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="misi[]" value="Menjaga kedaulatan dan keutuhan NKRI" placeholder="Misi KODIM 0403/OKU">
                                <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-add" onclick="tambahMisi()">
                            <i class="fas fa-plus me-2"></i>Tambah Misi
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_visi_misi" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Visi & Misi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TUGAS & FUNGSI -->
        <div class="tab-pane fade" id="tugas" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-tasks"></i> Tugas & Fungsi</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tugas Pokok</label>
                        <textarea class="form-control summernote" name="tugas" rows="10"><?= $pengaturan['tugas'] ?? '<p>Berdasarkan Undang-Undang RI No. 34 Tahun 2004 tentang TNI, tugas pokok KODIM 0403/OKU sebagai bagian dari TNI AD adalah:</p>
<ul>
    <li>Menegakkan kedaulatan negara dan mempertahankan keutuhan wilayah NKRI di Kabupaten Ogan Komering Ulu</li>
    <li>Melindungi segenap bangsa dan seluruh tumpah darah Indonesia di wilayah OKU</li>
    <li>Melaksanakan operasi militer untuk perang dan operasi militer selain perang</li>
    <li>Ikut serta dalam tugas pemeliharaan perdamaian regional dan internasional</li>
</ul>' ?></textarea>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_tugas" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Tugas & Fungsi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- NILAI-NILAI -->
        <div class="tab-pane fade" id="nilai" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-star"></i> Nilai-nilai TNI</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nilai-nilai TNI</label>
                        <textarea class="form-control summernote" name="nilai" rows="15"><?= $pengaturan['nilai'] ?? '<h5>Sapta Marga</h5>
<ol>
    <li>Kami warga negara negara kesatuan Republik Indonesia</li>
    <li>Kami patriot pembela bangsa dan negara</li>
    <li>Kami ksatria yang beriman dan bertakwa kepada Tuhan YME</li>
    <li>Kami menjunjung tinggi kehormatan prajurit</li>
    <li>Kami berjuang di jalan kebenaran</li>
    <li>Kami rela berkorban untuk bangsa dan negara</li>
    <li>Kami setia kepada pemimpin dan atasan</li>
</ol>

<h5>8 Wajib TNI</h5>
<ol>
    <li>Bersikap ramah tamah terhadap rakyat</li>
    <li>Bersikap sopan santun terhadap rakyat</li>
    <li>Menjaga kehormatan wanita</li>
    <li>Menjaga kehormatan diri di muka umum</li>
    <li>Senantiasa menjadi contoh dalam perbuatan</li>
    <li>Tidak pernah menyakiti rakyat</li>
    <li>Tidak sewenang-wenang terhadap rakyat</li>
    <li>Mencintai rakyat dengan segenap jiwa</li>
</ol>' ?></textarea>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_nilai" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Nilai-nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MOTTO -->
        <div class="tab-pane fade" id="motto" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-quote-right"></i> Motto TNI</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Motto TNI</label>
                        <input type="text" class="form-control" name="motto" value="<?= $pengaturan['motto'] ?? '"Dari Rakyat, Oleh Rakyat, Untuk Rakyat"' ?>" required>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_motto" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Motto
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="tab-pane fade" id="statistik" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-chart-bar"></i> Statistik</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Data Statistik (ditampilkan di beranda)</label>
                        <div id="statistik-container">
                            <?php 
                            if(mysqli_num_rows($statistik_query) > 0):
                                while($stat = mysqli_fetch_assoc($statistik_query)):
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="label[]" value="<?= $stat['label'] ?>" placeholder="Label (contoh: Personel)" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nilai[]" value="<?= $stat['nilai'] ?>" placeholder="Nilai (contoh: 870+)" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon[]">
                                        <option value="fas fa-users" <?= $stat['ikon'] == 'fas fa-users' ? 'selected' : '' ?>>👥 Personel</option>
                                        <option value="fas fa-building" <?= $stat['ikon'] == 'fas fa-building' ? 'selected' : '' ?>>🏢 Koramil</option>
                                        <option value="fas fa-flag" <?= $stat['ikon'] == 'fas fa-flag' ? 'selected' : '' ?>>🚩 Pos Koramil</option>
                                        <option value="fas fa-newspaper" <?= $stat['ikon'] == 'fas fa-newspaper' ? 'selected' : '' ?>>📰 Berita</option>
                                        <option value="fas fa-calendar" <?= $stat['ikon'] == 'fas fa-calendar' ? 'selected' : '' ?>>📅 Kegiatan</option>
                                        <option value="fas fa-award" <?= $stat['ikon'] == 'fas fa-award' ? 'selected' : '' ?>>🏆 Penghargaan</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="label[]" value="Personel" placeholder="Label" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nilai[]" value="870+" placeholder="Nilai" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon[]">
                                        <option value="fas fa-users" selected>👥 Personel</option>
                                        <option value="fas fa-building">🏢 Koramil</option>
                                        <option value="fas fa-flag">🚩 Pos Koramil</option>
                                        <option value="fas fa-newspaper">📰 Berita</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="label[]" value="Koramil" placeholder="Label" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nilai[]" value="15" placeholder="Nilai" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon[]">
                                        <option value="fas fa-users">👥 Personel</option>
                                        <option value="fas fa-building" selected>🏢 Koramil</option>
                                        <option value="fas fa-flag">🚩 Pos Koramil</option>
                                        <option value="fas fa-newspaper">📰 Berita</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="label[]" value="Pos Koramil" placeholder="Label" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nilai[]" value="15" placeholder="Nilai" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon[]">
                                        <option value="fas fa-users">👥 Personel</option>
                                        <option value="fas fa-building">🏢 Koramil</option>
                                        <option value="fas fa-flag" selected>🚩 Pos Koramil</option>
                                        <option value="fas fa-newspaper">📰 Berita</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-add" onclick="tambahStatistik()">
                            <i class="fas fa-plus me-2"></i>Tambah Statistik
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_statistik" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Statistik
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PROGRAM UNGGULAN -->
        <div class="tab-pane fade" id="program" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-star"></i> Program Unggulan</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Program Unggulan</label>
                        <div id="program-container">
                            <?php 
                            if(mysqli_num_rows($program_query) > 0):
                                while($prog = mysqli_fetch_assoc($program_query)):
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="judul_program[]" value="<?= $prog['judul'] ?>" placeholder="Judul" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="deskripsi_program[]" value="<?= $prog['deskripsi'] ?>" placeholder="Deskripsi" required>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="ikon_program[]">
                                        <option value="fas fa-home" <?= $prog['ikon'] == 'fas fa-home' ? 'selected' : '' ?>>🏠 TMMD</option>
                                        <option value="fas fa-hand-holding-heart" <?= $prog['ikon'] == 'fas fa-hand-holding-heart' ? 'selected' : '' ?>>❤️ Bakti Sosial</option>
                                        <option value="fas fa-user-plus" <?= $prog['ikon'] == 'fas fa-user-plus' ? 'selected' : '' ?>>👤 Rekrutmen</option>
                                        <option value="fas fa-comments" <?= $prog['ikon'] == 'fas fa-comments' ? 'selected' : '' ?>>💬 Komsos</option>
                                        <option value="fas fa-school" <?= $prog['ikon'] == 'fas fa-school' ? 'selected' : '' ?>>🏫 Babinsa Masuk Sekolah</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="judul_program[]" value="TMMD" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="deskripsi_program[]" value="TNI Manunggal Membangun Desa" required>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="ikon_program[]">
                                        <option value="fas fa-home" selected>🏠 TMMD</option>
                                        <option value="fas fa-hand-holding-heart">❤️ Bakti Sosial</option>
                                        <option value="fas fa-user-plus">👤 Rekrutmen</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="judul_program[]" value="Bakti Sosial" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="deskripsi_program[]" value="Pengabdian untuk Masyarakat" required>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="ikon_program[]">
                                        <option value="fas fa-home">🏠 TMMD</option>
                                        <option value="fas fa-hand-holding-heart" selected>❤️ Bakti Sosial</option>
                                        <option value="fas fa-user-plus">👤 Rekrutmen</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="judul_program[]" value="Rekrutmen" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="deskripsi_program[]" value="Penerimaan Prajurit TNI" required>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="ikon_program[]">
                                        <option value="fas fa-home">🏠 TMMD</option>
                                        <option value="fas fa-hand-holding-heart">❤️ Bakti Sosial</option>
                                        <option value="fas fa-user-plus" selected>👤 Rekrutmen</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-add" onclick="tambahProgram()">
                            <i class="fas fa-plus me-2"></i>Tambah Program
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_program" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Program Unggulan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TAUTAN PENTING -->
        <div class="tab-pane fade" id="tautan" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-link"></i> Tautan Penting</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tautan Penting (ditampilkan di sidebar)</label>
                        <div id="tautan-container">
                            <?php 
                            if($tautan_query && mysqli_num_rows($tautan_query) > 0):
                                while($tautan = mysqli_fetch_assoc($tautan_query)):
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nama_tautan[]" value="<?= $tautan['nama'] ?>" placeholder="Nama Tautan" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="link_tautan[]" value="<?= $tautan['link'] ?>" placeholder="URL" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon_tautan[]">
                                        <option value="fas fa-shield-alt" <?= $tautan['ikon'] == 'fas fa-shield-alt' ? 'selected' : '' ?>>🛡️ TNI AD</option>
                                        <option value="fas fa-anchor" <?= $tautan['ikon'] == 'fas fa-anchor' ? 'selected' : '' ?>>⚓ TNI AL</option>
                                        <option value="fas fa-fighter-jet" <?= $tautan['ikon'] == 'fas fa-fighter-jet' ? 'selected' : '' ?>>✈️ TNI AU</option>
                                        <option value="fas fa-gavel" <?= $tautan['ikon'] == 'fas fa-gavel' ? 'selected' : '' ?>>⚖️ Hukum</option>
                                        <option value="fas fa-hand-holding-heart" <?= $tautan['ikon'] == 'fas fa-hand-holding-heart' ? 'selected' : '' ?>>❤️ Bakti TNI</option>
                                        <option value="fas fa-download" <?= $tautan['ikon'] == 'fas fa-download' ? 'selected' : '' ?>>📥 Publikasi</option>
                                        <option value="fas fa-calendar-alt" <?= $tautan['ikon'] == 'fas fa-calendar-alt' ? 'selected' : '' ?>>📅 Agenda</option>
                                        <option value="fas fa-images" <?= $tautan['ikon'] == 'fas fa-images' ? 'selected' : '' ?>>🖼️ Galeri</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nama_tautan[]" value="TNI AD" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="link_tautan[]" value="#" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon_tautan[]">
                                        <option value="fas fa-shield-alt" selected>🛡️ TNI AD</option>
                                        <option value="fas fa-anchor">⚓ TNI AL</option>
                                        <option value="fas fa-fighter-jet">✈️ TNI AU</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nama_tautan[]" value="TNI AL" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="link_tautan[]" value="#" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon_tautan[]">
                                        <option value="fas fa-shield-alt">🛡️ TNI AD</option>
                                        <option value="fas fa-anchor" selected>⚓ TNI AL</option>
                                        <option value="fas fa-fighter-jet">✈️ TNI AU</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="nama_tautan[]" value="TNI AU" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="link_tautan[]" value="#" required>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="ikon_tautan[]">
                                        <option value="fas fa-shield-alt">🛡️ TNI AD</option>
                                        <option value="fas fa-anchor">⚓ TNI AL</option>
                                        <option value="fas fa-fighter-jet" selected>✈️ TNI AU</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-add" onclick="tambahTautan()">
                            <i class="fas fa-plus me-2"></i>Tambah Tautan
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_tautan" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Tautan Penting
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PENGUMUMAN -->
        <div class="tab-pane fade" id="pengumuman" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-bullhorn"></i> Pengumuman</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pengumuman (ditampilkan di sidebar)</label>
                        <div id="pengumuman-container">
                            <?php 
                            if(mysqli_num_rows($pengumuman_query) > 0):
                                while($peng = mysqli_fetch_assoc($pengumuman_query)):
                            ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="judul_pengumuman[]" value="<?= $peng['judul'] ?>" placeholder="Judul Pengumuman" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="isi_pengumuman[]" value="<?= $peng['isi'] ?>" placeholder="Isi Pengumuman" required>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" class="form-check-input" name="status_pengumuman[]" <?= $peng['status'] == 'aktif' ? 'checked' : '' ?>>
                                                <label class="form-check-label">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="judul_pengumuman[]" value="Rekrutmen Bintara PK TNI AD TA 2026" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="isi_pengumuman[]" value="Pendaftaran: 1 Mar - 30 Apr 2026" required>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" class="form-check-input" name="status_pengumuman[]" checked>
                                                <label class="form-check-label">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="judul_pengumuman[]" value="TMMD ke-127 Resmi Dibuka" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="isi_pengumuman[]" value="Lokasi: Kab. Banyuasin" required>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" class="form-check-input" name="status_pengumuman[]" checked>
                                                <label class="form-check-label">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="judul_pengumuman[]" value="Pemeriksaan Kesehatan Calon Tamtama" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="isi_pengumuman[]" value="Tanggal: 12-15 Februari 2026" required>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" class="form-check-input" name="status_pengumuman[]" checked>
                                                <label class="form-check-label">Aktif</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-add" onclick="tambahPengumuman()">
                            <i class="fas fa-plus me-2"></i>Tambah Pengumuman
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_pengumuman" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Pengumuman
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KONTAK DARURAT -->
        <div class="tab-pane fade" id="kontak" role="tabpanel">
            <div class="form-card">
                <div class="form-header">
                    <h3><i class="fas fa-phone-alt"></i> Kontak Darurat</h3>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nomor Darurat 24 Jam</label>
                        <input type="text" class="form-control" name="kontak_darurat" value="<?= $pengaturan['kontak_darurat'] ?? '110' ?>" required>
                        <small class="text-muted">Nomor yang dapat dihubungi dalam keadaan darurat (24 jam)</small>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="update_kontak_darurat" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Simpan Kontak Darurat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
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

    // Summernote
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'italic', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });

    // Tambah Misi
    function tambahMisi() {
        const container = document.getElementById('misi-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" class="form-control" name="misi[]" placeholder="Misi KODIM 0403/OKU">
            <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                <i class="fas fa-trash"></i>
            </button>
        `;
        container.appendChild(div);
    }

    // Tambah Statistik
    function tambahStatistik() {
        const container = document.getElementById('statistik-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2';
        div.innerHTML = `
            <div class="col-md-4">
                <input type="text" class="form-control" name="label[]" placeholder="Label (contoh: Personel)" required>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="nilai[]" placeholder="Nilai (contoh: 870+)" required>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="ikon[]">
                    <option value="fas fa-users">👥 Personel</option>
                    <option value="fas fa-building">🏢 Koramil</option>
                    <option value="fas fa-flag">🚩 Pos Koramil</option>
                    <option value="fas fa-newspaper">📰 Berita</option>
                    <option value="fas fa-calendar">📅 Kegiatan</option>
                    <option value="fas fa-award">🏆 Penghargaan</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    // Tambah Program
    function tambahProgram() {
        const container = document.getElementById('program-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2';
        div.innerHTML = `
            <div class="col-md-3">
                <input type="text" class="form-control" name="judul_program[]" placeholder="Judul Program" required>
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control" name="deskripsi_program[]" placeholder="Deskripsi" required>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="ikon_program[]">
                    <option value="fas fa-home">🏠 TMMD</option>
                    <option value="fas fa-hand-holding-heart">❤️ Bakti Sosial</option>
                    <option value="fas fa-user-plus">👤 Rekrutmen</option>
                    <option value="fas fa-comments">💬 Komsos</option>
                    <option value="fas fa-school">🏫 Babinsa Masuk Sekolah</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    // Tambah Tautan
    function tambahTautan() {
        const container = document.getElementById('tautan-container');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2';
        div.innerHTML = `
            <div class="col-md-3">
                <input type="text" class="form-control" name="nama_tautan[]" placeholder="Nama Tautan" required>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="link_tautan[]" placeholder="URL" value="#">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="ikon_tautan[]">
                    <option value="fas fa-shield-alt">🛡️ TNI AD</option>
                    <option value="fas fa-anchor">⚓ TNI AL</option>
                    <option value="fas fa-fighter-jet">✈️ TNI AU</option>
                    <option value="fas fa-gavel">⚖️ Hukum</option>
                    <option value="fas fa-hand-holding-heart">❤️ Bakti TNI</option>
                    <option value="fas fa-download">📥 Publikasi</option>
                    <option value="fas fa-calendar-alt">📅 Agenda</option>
                    <option value="fas fa-images">🖼️ Galeri</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger" onclick="this.closest('.row').remove()">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    }

    // Tambah Pengumuman
    function tambahPengumuman() {
        const container = document.getElementById('pengumuman-container');
        const card = document.createElement('div');
        card.className = 'card mb-3';
        card.innerHTML = `
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="judul_pengumuman[]" placeholder="Judul Pengumuman" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="isi_pengumuman[]" placeholder="Isi Pengumuman" required>
                    </div>
                    <div class="col-md-1">
                        <div class="form-check mt-2">
                            <input type="checkbox" class="form-check-input" name="status_pengumuman[]" checked>
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    // Auto hide alert
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // Open tab based on hash
    const hash = window.location.hash;
    if(hash) {
        const tab = document.querySelector(`[data-bs-target="${hash}"]`);
        if(tab) {
            new bootstrap.Tab(tab).show();
        }
    }
</script>
</body>
</html>