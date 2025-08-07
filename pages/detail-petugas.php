<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';
$target_jobdesk = isset($_GET['target_jobdesk']) ? $_GET['target_jobdesk'] : 'Tidak Diketahui';

// Data contoh petugas berdasarkan jobdesk
$daftar_petugas = [
    "Admin" => [
        ["nama" => "Widya", "bmd" => 15, "wakaf" => 10, "rutin" => 25, "panggilan" => 5, "bmd_setor" => 12, "wakaf_setor" => 8, "rutin_setor" => 20, "all_setor" => 40],
        ["nama" => "Luqman", "bmd" => 10, "wakaf" => 8, "rutin" => 12, "panggilan" => 3, "bmd_setor" => 8, "wakaf_setor" => 6, "rutin_setor" => 10, "all_setor" => 24]
    ],
    "Petugas Ukur" => [
        ["nama" => "Afta", "bmd" => 20, "wakaf" => 15, "rutin" => 25, "panggilan" => 8, "bmd_setor" => 18, "wakaf_setor" => 12, "rutin_setor" => 20, "all_setor" => 50],
        ["nama" => "Udin", "bmd" => 18, "wakaf" => 12, "rutin" => 20, "panggilan" => 6, "bmd_setor" => 15, "wakaf_setor" => 10, "rutin_setor" => 18, "all_setor" => 43],
        ["nama" => "Adam", "bmd" => 15, "wakaf" => 10, "rutin" => 15, "panggilan" => 5, "bmd_setor" => 12, "wakaf_setor" => 8, "rutin_setor" => 12, "all_setor" => 32]
    ],
    "Petugas Gambar" => [
        ["nama" => "Fauzi", "bmd" => 16, "wakaf" => 12, "rutin" => 18, "panggilan" => 7, "bmd_setor" => 14, "wakaf_setor" => 10, "rutin_setor" => 15, "all_setor" => 39],
        ["nama" => "Luki", "bmd" => 14, "wakaf" => 10, "rutin" => 16, "panggilan" => 5, "bmd_setor" => 12, "wakaf_setor" => 8, "rutin_setor" => 14, "all_setor" => 34]
    ],
    "Petugas Peta" => [
        ["nama" => "Afta", "bmd" => 25, "wakaf" => 20, "rutin" => 30, "panggilan" => 10, "bmd_setor" => 20, "wakaf_setor" => 15, "rutin_setor" => 25, "all_setor" => 60]
    ],
    "Petugas Minut" => [
        ["nama" => "Amel", "bmd" => 20, "wakaf" => 15, "rutin" => 25, "panggilan" => 8, "bmd_setor" => 18, "wakaf_setor" => 13, "rutin_setor" => 22, "all_setor" => 53]
    ],
    "Petugas Panggilan" => [
        ["nama" => "Tiyak", "bmd" => 50, "wakaf" => 40, "rutin" => 60, "panggilan" => 50, "bmd_setor" => 45, "wakaf_setor" => 35, "rutin_setor" => 55, "all_setor" => 135]
    ],
    "Sekpri Korsub" => [
        ["nama" => "Widya", "bmd" => 20, "wakaf" => 15, "rutin" => 25, "panggilan" => 15, "bmd_setor" => 18, "wakaf_setor" => 12, "rutin_setor" => 20, "all_setor" => 50],
        ["nama" => "Lastri", "bmd" => 15, "wakaf" => 10, "rutin" => 20, "panggilan" => 10, "bmd_setor" => 12, "wakaf_setor" => 8, "rutin_setor" => 15, "all_setor" => 35]
    ],
    "Sekpri Kasi" => [
        ["nama" => "Arik", "bmd" => 25, "wakaf" => 20, "rutin" => 30, "panggilan" => 15, "bmd_setor" => 22, "wakaf_setor" => 18, "rutin_setor" => 25, "all_setor" => 65],
        ["nama" => "Putri", "bmd" => 18, "wakaf" => 15, "rutin" => 22, "panggilan" => 10, "bmd_setor" => 15, "wakaf_setor" => 12, "rutin_setor" => 18, "all_setor" => 45],
        ["nama" => "Rahmat", "bmd" => 20, "wakaf" => 16, "rutin" => 24, "panggilan" => 12, "bmd_setor" => 18, "wakaf_setor" => 14, "rutin_setor" => 20, "all_setor" => 52]
    ]
];

$petugas_list = isset($daftar_petugas[$target_jobdesk]) ? $daftar_petugas[$target_jobdesk] : [];

// Tambahkan data pegawai dari session jika ada dan jobdesk sesuai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['pegawai_data'])) {
    foreach ($_SESSION['pegawai_data'] as $pegawai) {
        if (isset($pegawai['jobdesk']) && $pegawai['jobdesk'] === $target_jobdesk) {
            $petugas_list[] = [
                'nama' => isset($pegawai['nama']) ? $pegawai['nama'] : '-',
                'bmd' => 0,
                'wakaf' => 0,
                'rutin' => 0,
                'panggilan' => 0,
                'bmd_setor' => 0,
                'wakaf_setor' => 0,
                'rutin_setor' => 0,
                'all_setor' => 0
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail <?php echo htmlspecialchars($target_jobdesk); ?></title>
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
        <a href="informasi-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Informasi Berkas</a>
        <a href="logout.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Detail <?php echo htmlspecialchars($target_jobdesk); ?></h1>
        <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="back-link">← Kembali ke Rekap Keseluruhan</a>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Nama</th>
                    <th colspan="4">Berkas Masuk</th>
                    <th colspan="5">Setor</th>
                    <th rowspan="2">Tunggakan</th>
                    <?php
                    if (session_status() === PHP_SESSION_NONE) { session_start(); }
                    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <th rowspan="2">Aksi</th>
                    <?php endif; ?>
                </tr>
                <tr>
                    <th>BMD</th>
                    <th>Wakaf</th>
                    <th>Rutin</th>
                    <th>Total</th>
                    <th>Panggilan</th>
                    <th>BMD</th>
                    <th>Wakaf</th>
                    <th>Rutin</th>
                    <th>ALL</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($petugas_list as $petugas): 
                    $total_masuk = $petugas['bmd'] + $petugas['wakaf'] + $petugas['rutin'];
                    $tunggakan = $total_masuk - $petugas['all_setor'];
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($petugas['nama']); ?></td>
                    <td><?php echo $petugas['bmd']; ?></td>
                    <td><?php echo $petugas['wakaf']; ?></td>
                    <td><?php echo $petugas['rutin']; ?></td>
                    <td><?php echo $total_masuk; ?></td>
                    <td><?php echo $petugas['panggilan']; ?></td>
                    <td><?php echo $petugas['bmd_setor']; ?></td>
                    <td><?php echo $petugas['wakaf_setor']; ?></td>
                    <td><?php echo $petugas['rutin_setor']; ?></td>
                    <td><?php echo $petugas['all_setor']; ?></td>
                    <td><?php echo $tunggakan; ?></td>
                    <?php 
                    if (session_status() === PHP_SESSION_NONE) { session_start(); }
                    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <td>
                        <a href="edit-jobdesk.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>&target_jobdesk=<?php echo urlencode($target_jobdesk); ?>&edit_nama=<?php echo urlencode($petugas['nama']); ?>" class="crud-btn crud-btn-warning">Edit</a>
                        <a href="hapus-petugas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>&target_jobdesk=<?php echo urlencode($target_jobdesk); ?>&hapus_nama=<?php echo urlencode($petugas['nama']); ?>" class="crud-btn crud-btn-danger" onclick="return confirm('Yakin ingin menghapus petugas ini?');">Hapus</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
