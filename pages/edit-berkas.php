<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if user is admin
if ($jobdesk !== 'Admin') {
    header('Location: rekap-database.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama));
    exit();
}

// Find the data to edit
$data_to_edit = null;
if (isset($_SESSION['sample_data'])) {
    foreach ($_SESSION['sample_data'] as $data) {
        if ($data['id'] == $id) {
            $data_to_edit = $data;
            break;
        }
    }
}

if (!$data_to_edit) {
    header('Location: rekap-database.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . urlencode('Data tidak ditemukan!') . '&type=error');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the data
    foreach ($_SESSION['sample_data'] as &$data) {
        if ($data['id'] == $id) {
            $data['jenis_berkas'] = $_POST['jenis_berkas'];
            $data['status'] = $_POST['status'];
            $data['petugas'] = $_POST['petugas'];
            $data['tanggal_terima'] = $_POST['tanggal_terima'];
            $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';
            break;
        }
    }
    
    // Redirect back with success message
    $message = urlencode('Data berkas berhasil diupdate! (Demo Mode)');
    header('Location: rekap-database.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . $message . '&type=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berkas</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="form-page-container">
        <div class="form-page-header">
            <div class="header-content">
                <h1>✏️ Edit Berkas</h1>
                <p>Edit data berkas: <strong><?php echo htmlspecialchars($data_to_edit['nomor_berkas']); ?></strong></p>
            </div>
            <div class="header-actions">
                <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="btn btn-outline">
                    ← Kembali ke Rekap Database
                </a>
            </div>
        </div>

        <div class="form-page-content">
            <div class="form-container">
                <form method="POST" class="form-modern" id="editBerkasForm">
                    <div class="form-section">
                        <h3>📄 Informasi Berkas</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nomor_berkas">
                                    <span class="label-icon">🔢</span>
                                    Nomor Berkas
                                </label>
                                <input type="text" id="nomor_berkas" value="<?php echo htmlspecialchars($data_to_edit['nomor_berkas']); ?>" readonly class="form-readonly">
                                <div class="form-help">Nomor berkas tidak dapat diubah</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="jenis_berkas">
                                    <span class="label-icon">📋</span>
                                    Jenis Berkas
                                    <span class="required"></span>
                                </label>
                                <select name="jenis_berkas" id="jenis_berkas" required>
                                    <option value="">Pilih Jenis Berkas</option>
                                    <option value="Pengukuran Kadastral" <?php echo $data_to_edit['jenis_berkas'] == 'Pengukuran Kadastral' ? 'selected' : ''; ?>>Pengukuran Kadastral</option>
                                    <option value="Penataan Batas" <?php echo $data_to_edit['jenis_berkas'] == 'Penataan Batas' ? 'selected' : ''; ?>>Penataan Batas</option>
                                    <option value="Pemecahan" <?php echo $data_to_edit['jenis_berkas'] == 'Pemecahan' ? 'selected' : ''; ?>>Pemecahan</option>
                                    <option value="Penggabungan" <?php echo $data_to_edit['jenis_berkas'] == 'Penggabungan' ? 'selected' : ''; ?>>Penggabungan</option>
                                    <option value="Pengukuran Ulang" <?php echo $data_to_edit['jenis_berkas'] == 'Pengukuran Ulang' ? 'selected' : ''; ?>>Pengukuran Ulang</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="status">
                                    <span class="label-icon">🏷️</span>
                                    Status
                                    <span class="required"></span>
                                </label>
                                <select name="status" id="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="Baru" <?php echo $data_to_edit['status'] == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                                    <option value="Sedang Diproses" <?php echo $data_to_edit['status'] == 'Sedang Diproses' ? 'selected' : ''; ?>>Sedang Diproses</option>
                                    <option value="Selesai" <?php echo $data_to_edit['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="Ditunda" <?php echo $data_to_edit['status'] == 'Ditunda' ? 'selected' : ''; ?>>Ditunda</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="petugas">
                                    <span class="label-icon">👤</span>
                                    Petugas
                                    <span class="required"></span>
                                </label>
                                <input type="text" name="petugas" id="petugas" required placeholder="Nama petugas yang menangani" value="<?php echo htmlspecialchars($data_to_edit['petugas']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>📅 Informasi Tanggal</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="tanggal_terima">
                                    <span class="label-icon">📥</span>
                                    Tanggal Terima
                                    <span class="required"></span>
                                </label>
                                <input type="date" name="tanggal_terima" id="tanggal_terima" required value="<?php echo htmlspecialchars($data_to_edit['tanggal_terima']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="tanggal_selesai">
                                    <span class="label-icon">✅</span>
                                    Tanggal Selesai
                                    <span class="optional">(Opsional)</span>
                                </label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="<?php echo htmlspecialchars($data_to_edit['tanggal_selesai']); ?>">
                                <div class="form-help">Kosongkan jika berkas belum selesai</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                            ❌ Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            💾 Update Berkas
                        </button>
                    </div>
                </form>
            </div>

            <div class="form-sidebar">
                <div class="info-card">
                    <h4>✏️ Edit Mode</h4>
                    <ul>
                        <li>Nomor berkas tidak dapat diubah</li>
                        <li>Pastikan data yang diubah sudah benar</li>
                        <li>Status "Selesai" jika berkas sudah selesai</li>
                        <li>Isi tanggal selesai jika status "Selesai"</li>
                    </ul>
                </div>

                <div class="current-data">
                    <h4>📋 Data Saat Ini</h4>
                    <div class="data-item">
                        <strong>Nomor:</strong> <?php echo htmlspecialchars($data_to_edit['nomor_berkas']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Status:</strong> 
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $data_to_edit['status'])); ?>">
                            <?php echo htmlspecialchars($data_to_edit['status']); ?>
                        </span>
                    </div>
                    <div class="data-item">
                        <strong>Petugas:</strong> <?php echo htmlspecialchars($data_to_edit['petugas']); ?>
                    </div>
                </div>

                <div class="demo-info">
                    <h4>🚀 Demo Mode</h4>
                    <p>Perubahan data hanya tersimpan sementara dalam session browser.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('editBerkasForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            submitBtn.innerHTML = '⏳ Mengupdate...';
            submitBtn.disabled = true;
            
            // Basic validation
            const jenisberkas = document.getElementById('jenis_berkas').value;
            const status = document.getElementById('status').value;
            const petugas = document.getElementById('petugas').value;
            const tanggalTerima = document.getElementById('tanggal_terima').value;
            
            if (!jenisberkas || !status || !petugas || !tanggalTerima) {
                e.preventDefault();
                alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
                submitBtn.innerHTML = '💾 Update Berkas';
                submitBtn.disabled = false;
                return false;
            }
            
            // Validate date logic
            const tanggalSelesai = document.getElementById('tanggal_selesai').value;
            if (tanggalSelesai && tanggalSelesai < tanggalTerima) {
                e.preventDefault();
                alert('⚠️ Tanggal selesai tidak boleh lebih awal dari tanggal terima!');
                submitBtn.innerHTML = '💾 Update Berkas';
                submitBtn.disabled = false;
                return false;
            }
        });

        // Auto-update status based on tanggal_selesai
        document.getElementById('tanggal_selesai').addEventListener('change', function() {
            const statusSelect = document.getElementById('status');
            if (this.value) {
                statusSelect.value = 'Selesai';
            }
        });
    </script>
</body>
</html>
