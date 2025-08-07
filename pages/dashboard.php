<?php
$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo htmlspecialchars($nama); ?></title>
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
            <h1>Selamat Datang, <?php echo htmlspecialchars($nama); ?></h1>
            <p style="color: #666; margin-bottom: 30px;">Jobdesk: <?php echo htmlspecialchars($jobdesk); ?></p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
                    <h3 style="color: #004080; margin-bottom: 15px;">📊 Rekap Database</h3>
                    <p style="color: #666; margin-bottom: 15px;">Lihat seluruh data berkas dalam sistem</p>
                    <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" 
                       style="background-color: #004080; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                       Lihat Data
                    </a>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
                    <h3 style="color: #004080; margin-bottom: 15px;">📈 Rekap Keseluruhan</h3>
                    <p style="color: #666; margin-bottom: 15px;">Lihat rekap berkas per jobdesk petugas</p>
                    <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" 
                       style="background-color: #004080; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                       Lihat Rekap
                    </a>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
                    <h3 style="color: #004080; margin-bottom: 15px;">🔍 Informasi Berkas</h3>
                    <p style="color: #666; margin-bottom: 15px;">Cari dan lacak perpindahan berkas</p>
                    <a href="informasi-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" 
                       style="background-color: #004080; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                       Cari Berkas
                    </a>
                </div>
            </div>
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3 style="color: #004080; margin-bottom: 15px;">Informasi Sistem</h3>
                <ul style="color: #666; line-height: 1.6;">
                    <li><strong>Rekap Database:</strong> Menampilkan seluruh berkas yang ada dalam sistem dengan status terkini</li>
                    <li><strong>Rekap Keseluruhan:</strong> Menampilkan ringkasan berkas per jobdesk, dapat diklik untuk melihat detail petugas</li>
                    <li><strong>Informasi Berkas:</strong> Fitur pencarian berkas dan tracking perpindahan antar petugas</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
