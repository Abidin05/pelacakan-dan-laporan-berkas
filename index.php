<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jobdesk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Pelacakan dan Laporan SP</h1>
        <h2>Pilih Jobdesk</h2>
        <div class="jobdesk-grid">
            <?php
            $jobdesks = [
                 "Admin","Kasi/Korsub","Petugas Penjadwalan","Petugas Ukur", "Petugas Gambar", "Petugas Peta",
                "Petugas Minut", "Petugas Panggilan", "Sekpri Korsub",
                "Sekpri Kasi"
            ];
            foreach ($jobdesks as $jobdesk) {
                echo "<a class='jobdesk-btn' href='pages/pilih-nama.php?jobdesk=" . urlencode($jobdesk) . "'>$jobdesk</a>";
            }
            ?>
        </div>
    </div>
</body>
</html>
