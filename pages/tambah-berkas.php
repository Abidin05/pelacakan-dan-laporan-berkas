<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';

// Check if user is admin
if ($jobdesk !== 'Admin') {
    header('Location: rekap-database.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama));
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize sample data if not exists
    if (!isset($_SESSION['sample_data'])) {
        $_SESSION['sample_data'] = [];
    }
    
    $new_id = !empty($_SESSION['sample_data']) ? max(array_column($_SESSION['sample_data'], 'id')) + 1 : 1;
    $new_data = [
        'id' => $new_id,
        'nomor_berkas' => $_POST['nomor_berkas'],
        'jenis_berkas' => $_POST['jenis_berkas'],
        'status' => $_POST['status'],
        'petugas' => $_POST['petugas'],
        'tanggal_terima' => $_POST['tanggal_terima'],
        'tanggal_selesai' => $_POST['tanggal_selesai'] ?? ''
    ];
    
    $_SESSION['sample_data'][] = $new_data;
    
    // Redirect back with success message
    $message = urlencode('Data berkas berhasil ditambahkan! (Demo Mode)');
    header('Location: rekap-database.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . $message . '&type=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berkas Baru</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="form-page-container">
        <div class="form-page-header">
            <div class="header-content">
                <h1>➕ Tambah Berkas Baru</h1>
                <p>Masukkan data berkas baru ke dalam sistem</p>
            </div>
            <div class="header-actions">
                <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="btn btn-outline">
                    ← Kembali ke Rekap Database
                </a>
            </div>
        </div>

        <div class="form-page-content">
            <div class="form-container">
                <form method="POST" class="form-modern" id="tambahBerkasForm">
                    <div class="form-section">
                        <h3>📄 Informasi Berkas</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nomor_berkas">
                                    <span class="label-icon">🔢</span>
                                    Nomor Berkas
                                    <span class="required"></span>
                                </label>
                                <input type="text" name="nomor_berkas" id="nomor_berkas" required placeholder="Contoh: 011/2024">
                                <div class="form-help">Format: XXX/YYYY</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="jenis_berkas">
                                    <span class="label-icon">📋</span>
                                    Jenis Berkas
                                    <span class="required"></span>
                                </label>
                                <select name="jenis_berkas" id="jenis_berkas" required>
                                    <option value="">Pilih Jenis Berkas</option>
                                    <option value="Pengukuran Kadastral">Pengukuran Kadastral</option>
                                    <option value="Penataan Batas">Penataan Batas</option>
                                    <option value="Pemecahan">Pemecahan</option>
                                    <option value="Penggabungan">Penggabungan</option>
                                    <option value="Pengukuran Ulang">Pengukuran Ulang</option>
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
                                    <option value="Baru" selected>Baru</option>
                                    <option value="Sedang Diproses">Sedang Diproses</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Ditunda">Ditunda</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="petugas">
                                    <span class="label-icon">👤</span>
                                    Petugas
                                    <span class="required"></span>
                                </label>
                                <input type="text" name="petugas" id="petugas" required placeholder="Nama petugas yang menangani">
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
                                <input type="date" name="tanggal_terima" id="tanggal_terima" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="tanggal_selesai">
                                    <span class="label-icon">✅</span>
                                    Tanggal Selesai
                                    <span class="optional">(Opsional)</span>
                                </label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai">
                                <div class="form-help">Kosongkan jika berkas belum selesai</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                            ❌ Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            💾 Simpan Berkas
                        </button>
                    </div>
                </form>
            </div>

            <div class="form-sidebar">
                <div class="info-card">
                    <h4>💡 Tips Pengisian</h4>
                    <ul>
                        <li>Pastikan nomor berkas unik dan belum ada</li>
                        <li>Pilih jenis berkas sesuai dengan dokumen</li>
                        <li>Status "Baru" untuk berkas yang baru masuk</li>
                        <li>Isi tanggal selesai hanya jika berkas sudah selesai</li>
                    </ul>
                </div>

                <div class="demo-info">
                    <h4>🚀 Demo Mode</h4>
                    <p>Data yang disimpan hanya tersimpan sementara dalam session browser dan akan hilang saat browser ditutup.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set today's date as default for tanggal_terima
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_terima').value = today;
        });

        // Form validation
        document.getElementById('tambahBerkasForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            submitBtn.innerHTML = '⏳ Menyimpan...';
            submitBtn.disabled = true;
            
            // Basic validation
            const nomorBerkas = document.getElementById('nomor_berkas').value;
            const jenisberkas = document.getElementById('jenis_berkas').value;
            const status = document.getElementById('status').value;
            const petugas = document.getElementById('petugas').value;
            const tanggalTerima = document.getElementById('tanggal_terima').value;
            
            if (!nomorBerkas || !jenisberkas || !status || !petugas || !tanggalTerima) {
                e.preventDefault();
                alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
                submitBtn.innerHTML = '💾 Simpan Berkas';
                submitBtn.disabled = false;
                return false;
            }
            
            // Validate date logic
            const tanggalSelesai = document.getElementById('tanggal_selesai').value;
            if (tanggalSelesai && tanggalSelesai < tanggalTerima) {
                e.preventDefault();
                alert('⚠️ Tanggal selesai tidak boleh lebih awal dari tanggal terima!');
                submitBtn.innerHTML = '💾 Simpan Berkas';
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
