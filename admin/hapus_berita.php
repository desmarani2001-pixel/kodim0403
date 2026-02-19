<?php
session_start();
include "../config/koneksi.php";

// Cek session login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    
    // Ambil nama file gambar untuk dihapus
    $query_gambar = mysqli_query($conn, "SELECT gambar FROM berita WHERE id=$id");
    $data = mysqli_fetch_assoc($query_gambar);
    
    if($data && $data['gambar'] && file_exists("../uploads/berita/" . $data['gambar'])){
        unlink("../uploads/berita/" . $data['gambar']);
    }
    
    // Hapus berita
    $query = mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
    
    if($query){
        $_SESSION['success'] = "Berita berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus berita!";
    }
}

header("Location: berita.php");
exit();
?>