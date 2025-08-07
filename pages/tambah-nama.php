<?php
session_start();

// Inisialisasi data pegawai di session jika belum ada
if (!isset($_SESSION['pegawai_data'])) {
    $_SESSION['pegawai_data'] = [];
}

// Proses submit form
$message = '';
$message_type = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jobdesk = trim($_POST['jobdesk'] ?? '');
    if ($nama && $jobdesk) {
        // Cek duplikasi nama dan jobdesk
        $exists = false;
        foreach ($_SESSION['pegawai_data'] as $pegawai) {
            if (isset($pegawai['nama'], $pegawai['jobdesk']) && strtolower($pegawai['nama']) === strtolower($nama) && $pegawai['jobdesk'] === $jobdesk) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $_SESSION['pegawai_data'][] = [
                'nama' => $nama,
                'jobdesk' => $jobdesk
            ];
            $message = 'Pegawai berhasil ditambahkan!';
            $message_type = 'success';
        } else {
            $message = 'Pegawai dengan nama dan jobdesk tersebut sudah ada.';
            $message_type = 'error';
        }
    } else {
        $message = 'Nama dan Jobdesk wajib diisi.';
        $message_type = 'error';
    }
}

// Ambil daftar jobdesk dari data yang sudah ada
$jobdesk_list = array_unique(array_column($_SESSION['jobdesk_data'] ?? [], 'jobdesk'));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nama Pegawai</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
<div class="container">
    <h1>Tambah Nama Pegawai</h1>
    <?php if ($message): ?>
        <div class="message-alert message-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <form method="POST" class="form-modern" style="max-width:400px;margin:0 auto;">
        <div class="form-group">
            <label for="nama">Nama Pegawai <span class="required">*</span></label>
            <input type="text" id="nama" name="nama" required placeholder="Masukkan nama pegawai">
        </div>
        <div class="form-group">
            <label for="jobdesk">Jobdesk <span class="required">*</span></label>
            <select id="jobdesk" name="jobdesk" required>
                <option value="">-- Pilih Jobdesk --</option>
                <?php foreach ($jobdesk_list as $jobdesk): ?>
                    <option value="<?php echo htmlspecialchars($jobdesk); ?>"><?php echo htmlspecialchars($jobdesk); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
        $jobdesk_url = isset($_GET['jobdesk']) ? urlencode($_GET['jobdesk']) : 'Admin';
        $nama_url = isset($_GET['nama']) ? urlencode($_GET['nama']) : 'Admin';
        ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="rekap-keseluruhan.php?jobdesk=<?php echo $jobdesk_url; ?>&nama=<?php echo $nama_url; ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
    <!-- Tabel Daftar Pegawai dihapus, data akan dikelola di halaman lain -->
</div>
</body>
</html>
