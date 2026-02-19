<?php
// Konfigurasi database baru
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'tni_mil_id';  // Nama database baru

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8");

// Set timezone Jakarta
date_default_timezone_set('Asia/Jakarta');

// Fungsi untuk generate slug
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Fungsi untuk format tanggal Indonesia
if (!function_exists('tgl_indonesia')) {
    function tgl_indonesia($tanggal){
        $bulan = array (
            1 =>   'Januari',
                    'Februari',
                    'Maret',
                    'April',
                    'Mei',
                    'Juni',
                    'Juli',
                    'Agustus',
                    'September',
                    'Oktober',
                    'November',
                    'Desember'
        );
        $pecahkan = explode('-', $tanggal);

        return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
}


// Fungsi untuk generate no tiket laporan
function generateNoTiket() {
    $date = date('Ymd');
    $random = rand(1000, 9999);
    return "TIK-$date-$random";
}

// Fungsi untuk menghitung jumlah berita
function countBerita($conn) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE status='publish'");
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Fungsi untuk mendapatkan berita terbaru
function getBeritaTerbaru($conn, $limit = 6) {
    $query = mysqli_query($conn, "SELECT * FROM berita WHERE status='publish' ORDER BY tanggal DESC LIMIT $limit");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
    return $result;
}

// Fungsi untuk mendapatkan statistik
function getStatistik($conn) {
    $query = mysqli_query($conn, "SELECT * FROM statistik ORDER BY urutan");
    $result = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
    return $result;
}

// Fungsi untuk mendapatkan pengumuman aktif
function getPengumuman($conn) {
    $query = mysqli_query($conn, "SELECT * FROM pengumuman WHERE status='aktif' ORDER BY created_at DESC LIMIT 1");
    return mysqli_fetch_assoc($query);
}

// Tampilkan informasi koneksi (opsional, bisa dihapus)
// echo "Koneksi database berhasil ke: " . $db;
?>