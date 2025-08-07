<?php
// Handle transfer berkas
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jobdesk = $_POST['jobdesk'] ?? '';
    $nama = $_POST['nama'] ?? '';
    header('Location: informasi-berkas.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=Transfer berhasil');
    exit;
}

// Jika tidak ada POST data, redirect ke informasi berkas
header('Location: informasi-berkas.php');
exit;
?>
