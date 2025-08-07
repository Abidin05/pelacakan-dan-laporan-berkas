<?php
session_start();

// Hancurkan semua data sesi
session_destroy();

// Dapatkan protokol (http atau https)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";

// Dapatkan nama host (misalnya, localhost)
$host = $_SERVER['HTTP_HOST'];

// Dapatkan direktori skrip saat ini relatif terhadap root dokumen server
// Ini akan memberikan jalur seperti /sistem-pelacakan-laporan-sp/logout.php
// atau /sistem-pelacakan-laporan-sp/pages/logout.php
$script_path = $_SERVER['SCRIPT_NAME'];

// Dapatkan jalur dasar aplikasi (misalnya, /sistem-pelacakan-laporan-sp)
// Kita mencari nama folder proyek 'sistem-pelacakan-laporan-sp'
$app_folder_name = 'sistem-pelacakan-laporan-sp';
$base_path = '';

// Cari posisi nama folder aplikasi di jalur skrip
$app_root_pos = strpos($script_path, '/' . $app_folder_name);

if ($app_root_pos !== false) {
    // Ekstrak bagian dari jalur hingga dan termasuk nama folder aplikasi
    $base_path = substr($script_path, 0, $app_root_pos + strlen('/' . $app_folder_name));
} else {
    // Fallback jika nama folder aplikasi tidak ditemukan, gunakan direktori saat ini
    $base_path = dirname($script_path);
}

// Pastikan base_path tidak berakhir dengan slash jika hanya '/'
if ($base_path === '/') {
    $base_path = '';
}

// Hapus segmen '/pages' jika ada di base_path, sesuai permintaan Anda
// Ini adalah upaya untuk mengatasi masalah konfigurasi server lokal Anda
$unwanted_segment = '/pages';
if (strpos($base_path, $unwanted_segment) !== false) {
    $base_path = str_replace($unwanted_segment, '', $base_path);
}

// Bangun URL absolut lengkap untuk index.php
$redirect_url = $protocol . "://" . $host . $base_path . "/index.php";

header('Location: ' . $redirect_url);
exit();
?>
