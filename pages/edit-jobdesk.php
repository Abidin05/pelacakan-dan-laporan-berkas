<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if user is admin
if ($jobdesk !== 'Admin') {
    header('Location: rekap-keseluruhan.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama));
    exit();
}

// Find the data to edit
$data_to_edit = null;
if (isset($_SESSION['jobdesk_data'])) {
    foreach ($_SESSION['jobdesk_data'] as $data) {
        if ($data['id'] == $id) {
            $data_to_edit = $data;
            break;
        }
    }
}

if (!$data_to_edit) {
    header('Location: rekap-keseluruhan.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . urlencode('Data tidak ditemukan!') . '&type=error');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tunggakan = max(0, (int)$_POST['total_masuk'] - (int)$_POST['total_setor']);
    
    // Update the data
    foreach ($_SESSION['jobdesk_data'] as &$data) {
        if ($data['id'] == $id) {
            $data['jobdesk'] = $_POST['jobdesk'];
            $data['total_masuk'] = (int)$_POST['total_masuk'];
            $data['total_setor'] = (int)$_POST['total_setor'];
            $data['tunggakan'] = $tunggakan;
            break;
        }
    }
    
    // Redirect back with success message
    $message = urlencode('Data jobdesk berhasil diupdate! (Demo Mode)');
    header('Location: rekap-keseluruhan.php?jobdesk=' . urlencode($jobdesk) . '&nama=' . urlencode($nama) . '&message=' . $message . '&type=success');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jobdesk</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="form-page-container">
        <div class="form-page-header">
            <div class="header-content">
                <h1>✏️ Edit Jobdesk</h1>
                <p>Edit data jobdesk: <strong><?php echo htmlspecialchars($data_to_edit['jobdesk']); ?></strong></p>
            </div>
            <div class="header-actions">
                <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="btn btn-outline">
                    ← Kembali ke Rekap Keseluruhan
                </a>
            </div>
        </div>

        <div class="form-page-content">
            <div class="form-container">
                <form method="POST" class="form-modern" id="editJobdeskForm">
                    <div class="form-section">
                        <h3>👥 Informasi Jobdesk</h3>
                        
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="jobdesk">
                                    <span class="label-icon">🏢</span>
                                    Nama Jobdesk
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="jobdesk" id="jobdesk" required placeholder="Contoh: Petugas Administrasi" value="<?php echo htmlspecialchars($data_to_edit['jobdesk']); ?>">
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
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="total_masuk" id="total_masuk" required min="0" placeholder="0" value="<?php echo $data_to_edit['total_masuk']; ?>">
                                <div class="form-help">Jumlah berkas yang diterima</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="total_setor">
                                    <span class="label-icon">📤</span>
                                    Total Setor
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="total_setor" id="total_setor" required min="0" placeholder="0" value="<?php echo $data_to_edit['total_setor']; ?>">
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
                                <input type="number" name="tunggakan" id="tunggakan" readonly class="form-readonly" value="<?php echo $data_to_edit['tunggakan']; ?>">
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
                            💾 Update Jobdesk
                        </button>
                    </div>
                </form>
            </div>

            <div class="form-sidebar">
                <div class="info-card">
                    <h4>✏️ Edit Mode</h4>
                    <ul>
                        <li>Pastikan nama jobdesk sudah benar</li>
                        <li>Total Setor tidak boleh lebih besar dari Total Masuk</li>
                        <li>Tunggakan dan persentase akan dihitung otomatis</li>
                        <li>Periksa kembali data sebelum menyimpan</li>
                    </ul>
                </div>

                <div class="current-data">
                    <h4>📋 Data Saat Ini</h4>
                    <div class="data-item">
                        <strong>Jobdesk:</strong> <?php echo htmlspecialchars($data_to_edit['jobdesk']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Total Masuk:</strong> <?php echo number_format($data_to_edit['total_masuk']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Total Setor:</strong> <?php echo number_format($data_to_edit['total_setor']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Tunggakan:</strong> <?php echo number_format($data_to_edit['tunggakan']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Persentase:</strong> 
                        <?php 
                        $current_persentase = $data_to_edit['total_masuk'] > 0 ? round(($data_to_edit['total_setor'] / $data_to_edit['total_masuk']) * 100, 1) : 0;
                        echo $current_persentase . '%';
                        ?>
                    </div>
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
                    <p>Perubahan data hanya tersimpan sementara dalam session browser.</p>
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
        document.getElementById('editJobdeskForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            
            // Show loading state
            submitBtn.innerHTML = '⏳ Mengupdate...';
            submitBtn.disabled = true;
            
            // Basic validation
            const jobdesk = document.getElementById('jobdesk').value;
            const totalMasuk = parseInt(document.getElementById('total_masuk').value) || 0;
            const totalSetor = parseInt(document.getElementById('total_setor').value) || 0;
            
            if (!jobdesk || totalMasuk < 0 || totalSetor < 0) {
                e.preventDefault();
                alert('⚠️ Mohon lengkapi semua field dengan benar!');
                submitBtn.innerHTML = '💾 Update Jobdesk';
                submitBtn.disabled = false;
                return false;
            }
            
            if (totalSetor > totalMasuk) {
                e.preventDefault();
                alert('⚠️ Total Setor tidak boleh lebih besar dari Total Masuk!');
                submitBtn.innerHTML = '💾 Update Jobdesk';
                submitBtn.disabled = false;
                return false;
            }
        });

        // Initialize calculations on page load
        document.addEventListener('DOMContentLoaded', calculateStats);
    </script>
</body>
</html>
