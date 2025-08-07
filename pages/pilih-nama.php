<?php
$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';

// contoh data sementara
$daftar_petugas = [
    "Petugas Ukur" => ["Afta","Udin", "Adam",  "Agung", "Setiyawan", "Suryo", "Azra", "Amelia", "Andik", "Benny", "Cahyo", "Lenang", "Luqman", "Nico", "Nurul", "Putri", "Rama", "Ratna", "Reyhan", "Reza", "Sultan", "Tegar"],
    "Kasi/Korsub" => ["Kasi/Korsub"],
    "Petugas Penjadwalan" => ["Luqman"],
    "Petugas Gambar" => ["Fauzi","Luki", "Ambri", "Ega", "Subchi", "Chandra", "Ivan"],
    "Petugas Peta" => ["Afta"],
    "Petugas Minut" => ["Amel"],
    "Petugas Panggilan" => ["Tiyak"],
    "Sekpri Korsub" => ["Widya","Lastri"],
    "Sekpri Kasi" => ["Arik","Putri","Rahmat"],
    "Admin" => ["Widya","Luqman"],
    "petugas PU/Warkah" => ["Adit"]
];

$nama_petugas = isset($daftar_petugas[$jobdesk]) ? $daftar_petugas[$jobdesk] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Nama</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Pilih Nama</h1>
        <h2>Jobdesk : <?php echo htmlspecialchars($jobdesk); ?></h2>
        <div class="name-grid">
            <?php
            foreach ($nama_petugas as $nama) {
                // Tentukan redirect berdasarkan jobdesk
                if ($jobdesk === "Admin" || $jobdesk === "Kasi/Korsub") {
                    $url = "konfirmasi-kode.php?jobdesk=" . urlencode($jobdesk) . "&nama=" . urlencode($nama);
                } else {
                    $url = "dashboard.php?jobdesk=" . urlencode($jobdesk) . "&nama=" . urlencode($nama);
                }
                echo "<a class='name-btn' href='$url'>$nama</a>";
            }
            ?>
        </div>
    </div>
</body>
</html>
