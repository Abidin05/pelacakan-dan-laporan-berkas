<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';

// Check if user is admin
if ($jobdesk !== 'Admin') {
    header('Location: rekap-keseluruhan.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama));
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize jobdesk data if not exists
    if (!isset($_SESSION['jobdesk_data'])) {
        $_SESSION['jobdesk_data'] = [];
    }
    
    $new_id = !empty($_SESSION['jobdesk_data']) ? max(array_column($_SESSION['jobdesk_data'], 'id')) + 1 : 1;
    $tunggakan = max(0, (int)$_POST['total_masuk'] - (int)$_POST['total_setor']);
    
    $new_data = [
        'id' => $new_id,
        'jobdesk' => $_POST['jobdesk'],
        'total_masuk' => (int)$_POST['total_masuk'],
        'total_setor' => (int)$_POST['total_setor'],
        'tunggakan' => $tunggakan
    ];
    
    $_SESSION['jobdesk_data'][] = $new_data;
    
    // Redirect back with success message
    $message = urlencode('Data jobdesk berhasil ditambahkan!');
    header('Location: rekap-keseluruhan.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . $message . '&type=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jobdesk Baru</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="form-page-container">
        <div class="form-page-header">
            <div class="header-content">
                <h1>➕ Tambah Jobdesk Baru</h1>
                <p>Masukkan data jobdesk baru ke dalam sistem</p>
            </div>
            <div class="header-actions">
                <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="btn btn-outline">
                    ← Kembali ke Rekap Keseluruhan
                </a>
            </div>
        </div>

        <div class="form-page-content">
            <div class="form-container">
                <form method="POST" class="form-modern" id="tambahJobdeskForm">
                    <div class="form-section">
                        <h3>👥 Informasi Jobdesk</h3>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="jobdesk">
                                    <span class="label-icon">🏢</span>
                                    Nama Jobdesk
                                    <span class="required"></span>
                                </label>
                                <input type="text" name="jobdesk" id="jobdesk" required placeholder="">
                                <div class="form-help">Masukkan nama posisi/jabatan yang jelas</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>📊 Data Statistik</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="total_masuk">
                                    <span class="label-icon">📥</span>
                                    Total Masuk
                                    <span class="required"></span>
                                </label>
                                <input type="number" name="total_masuk" id="total_masuk" required min="0" placeholder="0">
                                <div class="form-help">Jumlah berkas yang diterima</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="total_setor">
                                    <span class="label-icon">📤</span>
                                    Total Setor
                                    <span class="required"></span>
                                </label>
                                <input type="number" name="total_setor" id="total_setor" required min="0" placeholder="0">
                                <div class="form-help">Jumlah berkas yang sudah diselesaikan</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="tunggakan">
                                    <span class="label-icon">⏳</span>
                                    Tunggakan
                                    <span class="auto-calc">(Otomatis)</span>
                                </label>
                                <input type="number" name="tunggakan" id="tunggakan" readonly class="form-readonly">
                                <div class="form-help">Dihitung otomatis: Total Masuk - Total Setor</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="persentase">
                                    <span class="label-icon">📈</span>
                                    Persentase Selesai
                                    <span class="auto-calc">(Otomatis)</span>
                                </label>
                                <input type="text" id="persentase" readonly class="form-readonly">
                                <div class="form-help">Dihitung otomatis: (Total Setor / Total Masuk) × 100%</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                            ❌ Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            💾 Simpan Jobdesk
                        </button>
                    </div>
                </form>
            </div>

            <div class="form-sidebar">
                <div class="info-card">
                    <h4>💡 Tips Pengisian</h4>
                    <ul>
                        <li>Gunakan nama jobdesk yang jelas dan spesifik</li>
                        <li>Total Setor tidak boleh lebih besar dari Total Masuk</li>
                        <li>Tunggakan dan persentase akan dihitung otomatis</li>
                        <li>Pastikan data statistik akurat</li>
                    </ul>
                </div>

                <div class="performance-indicator">
                    <h4>🎯 Indikator Performa</h4>
                    <div class="indicator-item">
                        <span class="indicator-color success"></span>
                        <strong>80-100%:</strong> Sangat Baik
                    </div>
                    <div class="indicator-item">
                        <span class="indicator-color warning"></span>
                        <strong>60-79%:</strong> Cukup Baik
                    </div>
                    <div class="indicator-item">
                        <span class="indicator-color danger"></span>
                        <strong>0-59%:</strong> Perlu Perbaikan
                    </div>
                </div>

                <div class="demo-info">
                    <h4>🚀 Demo Mode</h4>
                    <p>Data yang disimpan hanya tersimpan sementara dalam session browser dan akan hilang saat browser ditutup.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto calculate tunggakan and percentage
        function calculateStats() {
            const totalMasuk = parseInt(document.getElementById('total_masuk').value) || 0;
            const totalSetor = parseInt(document.getElementById('total_setor').value) || 0;
            const tunggakan = Math.max(0, totalMasuk - totalSetor);
            const persentase = totalMasuk > 0 ? ((totalSetor / totalMasuk) * 100).toFixed(1) : 0;
            
            document.getElementById('tunggakan').value = tunggakan;
            document.getElementById('persentase').value = persentase + '%';
            
            // Update colors based on performance
            const tungkakanField = document.getElementById('tunggakan');
            const persentaseField = document.getElementById('persentase');
            
            if (tunggakan === 0) {
                tungkakanField.style.color = '#388e3c';
            } else if (tunggakan <= 10) {
                tungkakanField.style.color = '#ff9800';
            } else {
                tungkakanField.style.color = '#f44336';
            }
            
            if (persentase >= 80) {
                persentaseField.style.color = '#388e3c';
            } else if (persentase >= 60) {
                persentaseField.style.color = '#ff9800';
            } else {
                persentaseField.style.color = '#f44336';
            }
        }

        document.getElementById('total_masuk').addEventListener('input', calculateStats);
        document.getElementById('total_setor').addEventListener('input', calculateStats);

        // Form validation
        document.getElementById('tambahJobdeskForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            submitBtn.innerHTML = '⏳ Menyimpan...';
            submitBtn.disabled = true;
            
            // Basic validation
            const jobdesk = document.getElementById('jobdesk').value;
            const totalMasuk = parseInt(document.getElementById('total_masuk').value) || 0;
            const totalSetor = parseInt(document.getElementById('total_setor').value) || 0;
            
            if (!jobdesk || totalMasuk < 0 || totalSetor < 0) {
                e.preventDefault();
                alert('⚠️ Mohon lengkapi semua field dengan benar!');
                submitBtn.innerHTML = '💾 Simpan Jobdesk';
                submitBtn.disabled = false;
                return false;
            }
            
            if (totalSetor > totalMasuk) {
                e.preventDefault();
                alert('⚠️ Total Setor tidak boleh lebih besar dari Total Masuk!');
                submitBtn.innerHTML = '💾 Simpan Jobdesk';
                submitBtn.disabled = false;
                return false;
            }
        });

        // Initialize calculations on page load
        document.addEventListener('DOMContentLoaded', calculateStats);
    </script>
</body>
</html>
