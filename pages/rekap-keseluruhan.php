<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';

// Check if user is admin
$is_admin = ($jobdesk === 'Admin');

// Initialize jobdesk data in session if not exists
if (!isset($_SESSION['jobdesk_data'])) {
  $_SESSION['jobdesk_data'] = [
      ['id' => 1, 'jobdesk' => 'Admin', 'total_masuk' => 50, 'total_setor' => 40, 'tunggakan' => 10],
      ['id' => 2, 'jobdesk' => 'Petugas Ukur', 'total_masuk' => 120, 'total_setor' => 100, 'tunggakan' => 20],
      ['id' => 3, 'jobdesk' => 'Petugas Gambar', 'total_masuk' => 95, 'total_setor' => 80, 'tunggakan' => 15],
      ['id' => 4, 'jobdesk' => 'Petugas Peta', 'total_masuk' => 85, 'total_setor' => 70, 'tunggakan' => 15],
      ['id' => 5, 'jobdesk' => 'Petugas Minut', 'total_masuk' => 60, 'total_setor' => 55, 'tunggakan' => 5],
      ['id' => 6, 'jobdesk' => 'Petugas Panggilan', 'total_masuk' => 200, 'total_setor' => 180, 'tunggakan' => 20],
      ['id' => 7, 'jobdesk' => 'Sekpri Korsub', 'total_masuk' => 75, 'total_setor' => 65, 'tunggakan' => 10],
      ['id' => 8, 'jobdesk' => 'Sekpri Kasi', 'total_masuk' => 90, 'total_setor' => 85, 'tunggakan' => 5]
  ];
}

// Handle delete operation
$message = '';
$message_type = '';

if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = (int)$_POST['id'];
  $_SESSION['jobdesk_data'] = array_filter($_SESSION['jobdesk_data'], function($data) use ($id) {
      return $data['id'] != $id;
  });
  $_SESSION['jobdesk_data'] = array_values($_SESSION['jobdesk_data']); // Reindex array
  $message = 'Data jobdesk berhasil dihapus!';
  $message_type = 'success';
}

// Check for messages from add/edit pages
if (isset($_GET['message'])) {
  $message = $_GET['message'];
  $message_type = $_GET['type'] ?? 'success';
}

$jobdesk_data = $_SESSION['jobdesk_data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Keseluruhan</title>
  <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
<div class="dashboard-container">
  <!-- Sidebar -->
  <div class="sidebar">
      <h2><?php echo htmlspecialchars($nama); ?></h2>
      <p class="jobdesk-label"><?php echo htmlspecialchars($jobdesk); ?></p>
      <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Rekap Database</a>
      <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="active">Rekap Keseluruhan</a>
      <a href="informasi-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Informasi Berkas</a>
      <a href="logout.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
      <h1>Rekap Keseluruhan</h1>
      
      <!-- Message Alert -->
      <?php if ($message): ?>
          <div class="message-alert message-<?php echo $message_type; ?>">
              <?php echo htmlspecialchars($message); ?>
          </div>
      <?php endif; ?>
      
      <!-- Admin Controls -->
      <?php if ($is_admin): ?>
          <div class="admin-controls">
              <h3>📊 Panel Admin - Kelola Data Jobdesk</h3>
              <a href="tambah-jobdesk.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="crud-btn crud-btn-success">
                  ➕ Tambah Jobdesk Baru
              </a>
              <a href="tambah-nama.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="crud-btn crud-btn-info">
                  👤 Tambah Nama Pegawai
              </a>
              <button class="crud-btn crud-btn-info" onclick="showStatsInfo()">
                  📈 Info Statistik
              </button>
          </div>
      <?php endif; ?>
      
      <table class="data-table">
          <thead>
              <tr>
                  <th>No</th>
                  <th>Jobdesk</th>
                  <th>Total Masuk</th>
                  <th>Total Setor</th>
                  <th>Tunggakan</th>
                  <th>Persentase</th>
                  <?php if ($is_admin): ?>
                      <th>Aksi</th>
                  <?php endif; ?>
              </tr>
          </thead>
          <tbody>
              <?php 
              $no = 1;
              foreach ($jobdesk_data as $data): 
                  $persentase = $data['total_masuk'] > 0 ? round(($data['total_setor'] / $data['total_masuk']) * 100, 1) : 0;
              ?>
              <tr>
                  <td><?php echo $no++; ?></td>
                  <td>
                      <a href="detail-petugas.php?target_jobdesk=<?php echo urlencode($data['jobdesk']); ?>&jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" style="color: #004080; text-decoration: none; font-weight: bold;">
                          <?php echo htmlspecialchars($data['jobdesk']); ?>
                      </a>
                  </td>
                  <td><span class="number-highlight primary"><?php echo number_format($data['total_masuk']); ?></span></td>
                  <td><span class="number-highlight success"><?php echo number_format($data['total_setor']); ?></span></td>
                  <td><span class="number-highlight danger"><?php echo number_format($data['tunggakan']); ?></span></td>
                  <td>
                      <div class="progress-container">
                          <div class="progress-bar">
                              <div class="progress-fill progress-<?php echo $persentase >= 80 ? 'success' : ($persentase >= 60 ? 'warning' : 'danger'); ?>" style="width: <?php echo $persentase; ?>%;"></div>
                          </div>
                          <span class="progress-text progress-<?php echo $persentase >= 80 ? 'success' : ($persentase >= 60 ? 'warning' : 'danger'); ?>">
                              <?php echo $persentase; ?>%
                          </span>
                      </div>
                  </td>
                  <?php if ($is_admin): ?>
                      <td class="table-actions">
                          <a href="edit-jobdesk.php?id=<?php echo $data['id']; ?>&jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="crud-btn crud-btn-warning crud-btn-sm">
                              ✏️ Edit
                          </a>
                          <button class="crud-btn crud-btn-danger crud-btn-sm" onclick="confirmDelete(<?php echo $data['id']; ?>, '<?php echo htmlspecialchars($data['jobdesk']); ?>')">
                              🗑️ Hapus
                          </button>
                      </td>
                  <?php endif; ?>
              </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
      
      <!-- Summary Statistics -->
      <div class="summary-stats">
          <h3>📊 Ringkasan Keseluruhan</h3>
          <div class="stats-grid">
              <?php
              $total_masuk_all = array_sum(array_column($jobdesk_data, 'total_masuk'));
              $total_setor_all = array_sum(array_column($jobdesk_data, 'total_setor'));
              $total_tunggakan_all = array_sum(array_column($jobdesk_data, 'tunggakan'));
              $persentase_all = $total_masuk_all > 0 ? round(($total_setor_all / $total_masuk_all) * 100, 1) : 0;
              ?>
              <div class="stat-item stat-primary">
                  <strong>Total Masuk</strong>
                  <span class="stat-number"><?php echo number_format($total_masuk_all); ?></span>
              </div>
              <div class="stat-item stat-success">
                  <strong>Total Setor</strong>
                  <span class="stat-number"><?php echo number_format($total_setor_all); ?></span>
              </div>
              <div class="stat-item stat-danger">
                  <strong>Total Tunggakan</strong>
                  <span class="stat-number"><?php echo number_format($total_tunggakan_all); ?></span>
              </div>
              <div class="stat-item stat-info">
                  <strong>Efisiensi</strong>
                  <span class="stat-number"><?php echo $persentase_all; ?>%</span>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- Stats Info Modal -->
<div id="statsModal" class="crud-modal">
  <div class="crud-modal-content">
      <div class="crud-modal-header">
          <h2>📈 Informasi Statistik</h2>
          <span class="crud-close" onclick="closeStatsModal()">&times;</span>
      </div>
      
      <div class="crud-modal-body">
          <div style="text-align: center; padding: 20px;">
              <h3 style="color: #004080; margin-bottom: 15px;">📊 Penjelasan Kolom Data</h3>
              
              <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; text-align: left;">
                  <h4 style="color: #004080; margin-bottom: 10px;">📋 Keterangan:</h4>
                  <ul style="margin: 0; padding-left: 20px; line-height: 1.8;">
                      <li><strong>Total Masuk:</strong> Jumlah berkas yang diterima</li>
                      <li><strong>Total Setor:</strong> Jumlah berkas yang sudah diselesaikan</li>
                      <li><strong>Tunggakan:</strong> Berkas yang belum selesai (Masuk - Setor)</li>
                      <li><strong>Persentase:</strong> Tingkat penyelesaian (Setor/Masuk × 100%)</li>
                  </ul>
              </div>
              
              <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 15px 0;">
                  <h4 style="color: #388e3c; margin-bottom: 10px;">🎯 Indikator Performa:</h4>
                  <div style="text-align: left;">
                      <div style="margin: 8px 0;">🟢 <strong>80-100%:</strong> Sangat Baik</div>
                      <div style="margin: 8px 0;">🟡 <strong>60-79%:</strong> Cukup Baik</div>
                      <div style="margin: 8px 0;">🔴 <strong>0-59%:</strong> Perlu Perbaikan</div>
                  </div>
              </div>
              
              <button class="crud-btn crud-btn-info" onclick="closeStatsModal()">
                  👍 Mengerti
              </button>
          </div>
      </div>
  </div>
</div>

<!-- Form Delete Hidden -->
<form id="deleteForm" method="POST" style="display: none;">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id" id="deleteId">
</form>

<script>
function showStatsInfo() {
  document.getElementById('statsModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
}

function closeStatsModal() {
  document.getElementById('statsModal').style.display = 'none';
  document.body.style.overflow = 'auto';
}

function confirmDelete(id, jobdeskName) {
  if (confirm('🗑️ Konfirmasi Hapus\n\nApakah Anda yakin ingin menghapus data jobdesk "' + jobdeskName + '"?\n\n⚠️ Data yang dihapus tidak dapat dikembalikan!\n\n(Demo Mode - data hanya hilang dari session)')) {
      document.getElementById('deleteId').value = id;
      document.getElementById('deleteForm').submit();
  }
}

// Close modal when clicking outside
window.onclick = function(event) {
  const statsModal = document.getElementById('statsModal');
  if (event.target === statsModal) {
      closeStatsModal();
  }
}
</script>

</body>
</html>
