<?php
// PRG pattern: jika ada POST pencarian, redirect ke GET dengan semua parameter di URL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nomor_berkas']) && isset($_POST['tahun'])) {
    $redirect_url = 'informasi-berkas.php?jobdesk=' . urlencode($_POST['jobdesk'] ?? '') . '&nama=' . urlencode($_POST['nama'] ?? '') . '&nomor_berkas=' . urlencode($_POST['nomor_berkas']) . '&tahun=' . urlencode($_POST['tahun']);
    header('Location: ' . $redirect_url);
    exit;
}

$jobdesk = $_GET['jobdesk'] ?? '';
$nama = $_GET['nama'] ?? '';
$nomor_berkas = $_GET['nomor_berkas'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$search_performed = !empty($nomor_berkas) && !empty($tahun);

// Cek identitas
$show_identity_error = ($jobdesk === '' || $nama === '');

// Handle message dari transfer
$message = isset($_GET['message']) ? $_GET['message'] : '';

// Data contoh berkas
$sample_berkas = [
    [
        'nomor_berkas' => '001/2024',
        'jenis_berkas' => 'Pengukuran Kadastral',
        'status' => 'Sedang Diproses',
        'petugas_saat_ini' => 'Afta',
        'jobdesk_petugas' => 'Petugas Ukur',
        'riwayat_proses' => 'Admin → Petugas Ukur',
        'tahun' => '2024'
    ],
    [
        'nomor_berkas' => '002/2024',
        'jenis_berkas' => 'Penataan Batas',
        'status' => 'Baru',
        'petugas_saat_ini' => 'Widya',
        'jobdesk_petugas' => 'Admin',
        'riwayat_proses' => 'Baru masuk',
        'tahun' => '2024'
    ],
    [
        'nomor_berkas' => '003/2024',
        'jenis_berkas' => 'Pemecahan',
        'status' => 'Selesai',
        'petugas_saat_ini' => '-',
        'jobdesk_petugas' => '-',
        'riwayat_proses' => 'Admin → Petugas Ukur → Petugas Gambar → Selesai',
        'tahun' => '2024'
    ],
    [
        'nomor_berkas' => '004/2024',
        'jenis_berkas' => 'Penggabungan',
        'status' => 'Sedang Diproses',
        'petugas_saat_ini' => 'Fauzi',
        'jobdesk_petugas' => 'Petugas Gambar',
        'riwayat_proses' => 'Admin → Petugas Gambar',
        'tahun' => '2024'
    ],
    [
        'nomor_berkas' => '005/2024',
        'jenis_berkas' => 'Pengukuran Ulang',
        'status' => 'Ditunda',
        'petugas_saat_ini' => 'Adam',
        'jobdesk_petugas' => 'Petugas Ukur',
        'riwayat_proses' => 'Admin → Petugas Ukur (Ditunda)',
        'tahun' => '2024'
    ]
];

// Filter berkas berdasarkan pencarian
$filtered_berkas = [];
if ($search_performed) {
    foreach ($sample_berkas as $berkas) {
        if (strpos($berkas['nomor_berkas'], $nomor_berkas) !== false && $berkas['tahun'] == $tahun) {
            $filtered_berkas[] = $berkas;
        }
    }
}

// Definisi alur perpindahan berkas
$transfer_options = [
    'Petugas Ukur' => ['Petugas Panggilan', 'Petugas Gambar'],
    'Petugas Gambar' => ['Petugas Panggilan', 'Petugas Minut', 'Petugas Peta'],
    'Petugas Peta' => ['Petugas Panggilan', 'Sekpri Korsub'],
    'Sekpri Korsub' => ['Petugas Panggilan', 'Sekpri Kasi'],
    'Sekpri Kasi' => ['Petugas Panggilan', 'Selesai'],
    'Petugas Panggilan' => ['Petugas Ukur', 'Petugas Gambar', 'Sekpri Korsub', 'Sekpri Kasi'],
    'Admin' => ['Petugas Ukur', 'Petugas Gambar', 'Petugas Peta']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Berkas</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css">
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><?php echo htmlspecialchars($nama); ?></h2>
        <p class="jobdesk-label"><?php echo htmlspecialchars($jobdesk); ?></p>
        <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Rekap Database</a>
        <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Rekap Keseluruhan</a>
        <a href="informasi-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="active">Informasi Berkas</a>
        <a href="logout.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Informasi Berkas</h1>
        
        <?php if ($message): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Form Pencarian -->
        <div class="search-form">
            <h3>Pencarian Berkas</h3>
            <form method="POST">
                <input type="hidden" name="jobdesk" value="<?php echo htmlspecialchars($jobdesk); ?>">
                <input type="hidden" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
                <input type="text" name="nomor_berkas" placeholder="Nomor Berkas (contoh: 001)" value="<?php echo htmlspecialchars($nomor_berkas); ?>" required>
                <input type="number" name="tahun" placeholder="Tahun" value="<?php echo htmlspecialchars($tahun); ?>" min="2020" max="2030" required>
                <button type="submit">Cari Berkas</button>
            </form>
            <p style="color: #666; font-size: 14px; margin-top: 10px;">
                <strong>Contoh pencarian:</strong> Nomor Berkas: "001" atau "002", Tahun: "2024"
            </p>
        </div>

        <?php if ($search_performed): ?>
            <?php if (empty($filtered_berkas)): ?>
                <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; border: 1px solid #ffeaa7;">
                    <strong>Berkas tidak ditemukan.</strong> Silakan periksa kembali nomor berkas dan tahun yang Anda masukkan.
                </div>
            <?php else: ?>
                <h3 style="color: #004080; margin-bottom: 15px;">Hasil Pencarian (<?php echo count($filtered_berkas); ?> berkas ditemukan)</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Berkas</th>
                            <th>Jenis Berkas</th>
                            <th>Status</th>
                            <th>Petugas Saat Ini</th>
                            <th>Jobdesk Petugas</th>
                            <th>Riwayat Proses</th>
                            <th>Tahun</th>
                            <th>Aksi Transfer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($filtered_berkas as $berkas): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($berkas['nomor_berkas']); ?></strong></td>
                            <td><?php echo htmlspecialchars($berkas['jenis_berkas']); ?></td>
                            <td>
                                <span style="
                                    padding: 4px 8px; 
                                    border-radius: 4px; 
                                    font-size: 12px; 
                                    font-weight: bold;
                                    <?php 
                                    switch($berkas['status']) {
                                        case 'Baru': echo 'background-color: #e3f2fd; color: #1976d2;'; break;
                                        case 'Sedang Diproses': echo 'background-color: #fff3e0; color: #f57c00;'; break;
                                        case 'Selesai': echo 'background-color: #e8f5e8; color: #388e3c;'; break;
                                        case 'Ditunda': echo 'background-color: #ffebee; color: #d32f2f;'; break;
                                    }
                                    ?>
                                ">
                                    <?php echo htmlspecialchars($berkas['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($berkas['petugas_saat_ini']); ?></td>
                            <td><?php echo htmlspecialchars($berkas['jobdesk_petugas']); ?></td>
                            <td style="font-size: 12px;"><?php echo htmlspecialchars($berkas['riwayat_proses']); ?></td>
                            <td><?php echo htmlspecialchars($berkas['tahun']); ?></td>
                            <td>
                                <?php if ($berkas['status'] != 'Selesai' && isset($transfer_options[$berkas['jobdesk_petugas']])): ?>
                                    <div class="transfer-form">
                                        <form method="POST" action="transfer-berkas.php" style="display: inline;">
                                            <input type="hidden" name="nomor_berkas" value="<?php echo htmlspecialchars($berkas['nomor_berkas']); ?>">
                                            <input type="hidden" name="current_jobdesk" value="<?php echo htmlspecialchars($berkas['jobdesk_petugas']); ?>">
                                            <input type="hidden" name="return_url" value="<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">
                                            <input type="hidden" name="jobdesk" value="<?php echo htmlspecialchars($jobdesk); ?>">
                                            <input type="hidden" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
                                            <!-- DEBUG: jobdesk=<?php echo htmlspecialchars($jobdesk); ?>, nama=<?php echo htmlspecialchars($nama); ?> -->
                                            <select name="target_jobdesk" required>
                                                <option value="">Pilih Tujuan</option>
                                                <?php foreach ($transfer_options[$berkas['jobdesk_petugas']] as $option): ?>
                                                    <option value="<?php echo htmlspecialchars($option); ?>"><?php echo htmlspecialchars($option); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit">Transfer</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #666; font-size: 12px;">
                                        <?php echo $berkas['status'] == 'Selesai' ? 'Berkas Selesai' : 'Tidak dapat ditransfer'; ?>
                                    </span>
                                <?php endif; ?>
                            </td>
        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php else: ?>
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3 style="color: #004080; margin-bottom: 15px;">Cara Menggunakan Pencarian Berkas</h3>
                <ol style="color: #666; line-height: 1.6;">
                    <li>Masukkan nomor berkas (contoh: 001, 002, 003)</li>
                    <li>Pilih tahun berkas (contoh: 2024)</li>
                    <li>Klik tombol "Cari Berkas"</li>
                    <li>Hasil pencarian akan menampilkan informasi lengkap berkas</li>
                    <li>Untuk berkas yang belum selesai, Anda dapat melakukan transfer ke petugas lain</li>
                </ol>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
