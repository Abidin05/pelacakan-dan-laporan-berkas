<?php
session_start();

$jobdesk = isset($_GET['jobdesk']) ? $_GET['jobdesk'] : 'Tidak Diketahui';
$nama = isset($_GET['nama']) ? $_GET['nama'] : 'Anonim';

// Check if user is admin
$is_admin = ($jobdesk === 'Admin');

// Initialize sample data in session if not exists
if (!isset($_SESSION['sample_data'])) {
  $_SESSION['sample_data'] = [
      [
          'id' => 1,
          'nomor_berkas' => '001/2024',
          'jenis_berkas' => 'Pengukuran Kadastral',
          'status' => 'Sedang Diproses',
          'petugas' => 'Afta',
          'tanggal_terima' => '2024-01-15',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 2,
          'nomor_berkas' => '002/2024',
          'jenis_berkas' => 'Penataan Batas',
          'status' => 'Baru',
          'petugas' => 'Widya',
          'tanggal_terima' => '2024-01-16',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 3,
          'nomor_berkas' => '003/2024',
          'jenis_berkas' => 'Pemecahan',
          'status' => 'Selesai',
          'petugas' => 'Fauzi',
          'tanggal_terima' => '2024-01-10',
          'tanggal_selesai' => '2024-01-20'
      ],
      [
          'id' => 4,
          'nomor_berkas' => '004/2024',
          'jenis_berkas' => 'Penggabungan',
          'status' => 'Sedang Diproses',
          'petugas' => 'Luki',
          'tanggal_terima' => '2024-01-12',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 5,
          'nomor_berkas' => '005/2024',
          'jenis_berkas' => 'Pengukuran Ulang',
          'status' => 'Ditunda',
          'petugas' => 'Adam',
          'tanggal_terima' => '2024-01-14',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 6,
          'nomor_berkas' => '006/2024',
          'jenis_berkas' => 'Pengukuran Kadastral',
          'status' => 'Selesai',
          'petugas' => 'Udin',
          'tanggal_terima' => '2024-01-08',
          'tanggal_selesai' => '2024-01-18'
      ],
      [
          'id' => 7,
          'nomor_berkas' => '007/2024',
          'jenis_berkas' => 'Penataan Batas',
          'status' => 'Sedang Diproses',
          'petugas' => 'Amel',
          'tanggal_terima' => '2024-01-17',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 8,
          'nomor_berkas' => '008/2024',
          'jenis_berkas' => 'Pemecahan',
          'status' => 'Baru',
          'petugas' => 'Tiyak',
          'tanggal_terima' => '2024-01-19',
          'tanggal_selesai' => ''
      ],
      [
          'id' => 9,
          'nomor_berkas' => '009/2024',
          'jenis_berkas' => 'Penggabungan',
          'status' => 'Selesai',
          'petugas' => 'Lastri',
          'tanggal_terima' => '2024-01-05',
          'tanggal_selesai' => '2024-01-15'
      ],
      [
          'id' => 10,
          'nomor_berkas' => '010/2024',
          'jenis_berkas' => 'Pengukuran Ulang',
          'status' => 'Sedang Diproses',
          'petugas' => 'Arik',
          'tanggal_terima' => '2024-01-18',
          'tanggal_selesai' => ''
      ]
  ];
}

// Handle delete operation
$message = '';
$message_type = '';

if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = (int)$_POST['id'];
  $_SESSION['sample_data'] = array_filter($_SESSION['sample_data'], function($data) use ($id) {
      return $data['id'] != $id;
  });
  $_SESSION['sample_data'] = array_values($_SESSION['sample_data']); // Reindex array
  $message = 'Data berkas berhasil dihapus! (Demo Mode)';
  $message_type = 'success';
}

// Check for messages from add/edit pages
if (isset($_GET['message'])) {
  $message = $_GET['message'];
  $message_type = $_GET['type'] ?? 'success';
}

$sample_data = $_SESSION['sample_data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Database</title>
  <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css?v=<?php echo time(); ?>">
  <style>
    /* Penyesuaian ukuran tabel dan tombol agar konsisten dengan rekap-keseluruhan */
    .data-table th, .data-table td {
      padding: 12px !important;
      font-size: 14px !important;
    }
    .data-table {
      font-size: 14px !important;
      border-radius: 8px !important;
      overflow: hidden !important;
    }
    .table-actions {
      gap: 5px !important;
      flex-wrap: wrap !important;
      justify-content: center !important;
    }
    .table-actions .crud-btn {
      margin: 2px !important;
      padding: 6px 10px !important;
      font-size: 11px !important;
      min-height: 32px !important;
    }
    .crud-btn-success, .crud-btn-info {
      padding: 12px 20px !important;
      min-height: 44px !important;
      font-size: 14px !important;
    }
    /* Tombol tambah berkas baru dan info demo mode disamakan ukurannya (lebih kecil, persis sama) */
    .admin-controls .crud-btn-success,
    .admin-controls .crud-btn-info {
      padding: 12px 20px !important;
      font-size: 12px !important;
      min-height: 14px !important;
    }
  </style>
</head>
<body>
<div class="dashboard-container">
  <!-- Sidebar -->
  <div class="sidebar">
      <h2><?php echo htmlspecialchars($nama); ?></h2>
      <p class="jobdesk-label"><?php echo htmlspecialchars($jobdesk); ?></p>
      <a href="rekap-database.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="active">Rekap Database</a>
      <a href="rekap-keseluruhan.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Rekap Keseluruhan</a>
      <a href="informasi-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">Informasi Berkas</a>
      <a href="logout.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>">logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
      <h1>Rekap Database</h1>
      <p>Menampilkan seluruh data berkas yang ada dalam sistem</p>
      
      <!-- Message Alert -->
      <?php if ($message): ?>
          <div class="message-alert message-<?php echo $message_type; ?>">
              <?php echo htmlspecialchars($message); ?>
          </div>
      <?php endif; ?>
      
      <!-- Admin Controls -->
      <?php if ($is_admin): ?>
          <div class="admin-controls">
              <h3>🔧 Panel Admin - Kelola Data Berkas</h3>
              <a href="tambah-berkas.php?jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="crud-btn crud-btn-success">
                  ➕ Tambah Berkas Baru
              </a>
              <button class="crud-btn crud-btn-info" onclick="showDemoInfo()">
                  ℹ️ Info Demo Mode
              </button>
          </div>
      <?php endif; ?>
      
      <table class="data-table">
          <thead>
              <tr>
                  <th>No</th>
                  <th>Nomor Berkas</th>
                  <th>Jenis Berkas</th>
                  <th>Status</th>
                  <th>Petugas</th>
                  <th>Tanggal Terima</th>
                  <th>Tanggal Selesai</th>
                  <?php if ($is_admin): ?>
                      <th>Aksi</th>
                  <?php endif; ?>
              </tr>
          </thead>
          <tbody>
              <?php 
              $no = 1;
              foreach ($sample_data as $data): 
              ?>
              <tr>
                  <td><?php echo $no++; ?></td>
                  <td><strong><?php echo htmlspecialchars($data['nomor_berkas']); ?></strong></td>
                  <td><?php echo htmlspecialchars($data['jenis_berkas']); ?></td>
                  <td>
                      <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $data['status'])); ?>">
                          <?php echo htmlspecialchars($data['status']); ?>
                      </span>
                  </td>
                  <td><?php echo htmlspecialchars($data['petugas']); ?></td>
                  <td><?php echo htmlspecialchars($data['tanggal_terima']); ?></td>
                  <td><?php echo htmlspecialchars($data['tanggal_selesai'] ?: '-'); ?></td>
                  <?php if ($is_admin): ?>
                      <td class="table-actions">
                          <a href="edit-berkas.php?id=<?php echo $data['id']; ?>&jobdesk=<?php echo urlencode($jobdesk); ?>&nama=<?php echo urlencode($nama); ?>" class="crud-btn crud-btn-warning crud-btn-sm">
                              ✏️ Edit
                          </a>
                          <button class="crud-btn crud-btn-danger crud-btn-sm" onclick="confirmDelete(<?php echo $data['id']; ?>, '<?php echo htmlspecialchars($data['nomor_berkas']); ?>')">
                              🗑️ Hapus
                          </button>
                      </td>
                  <?php endif; ?>
              </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
      
      <div class="summary-stats">
          <h3>📊 Ringkasan Data</h3>
          <div class="stats-grid">
              <div class="stat-item stat-primary">
                  <strong>Total Berkas</strong>
                  <span class="stat-number"><?php echo count($sample_data); ?></span>
              </div>
              <div class="stat-item stat-success">
                  <strong>Selesai</strong>
                  <span class="stat-number">
                      <?php echo count(array_filter($sample_data, function($item) { return $item['status'] == 'Selesai'; })); ?>
                  </span>
              </div>
              <div class="stat-item stat-warning">
                  <strong>Diproses</strong>
                  <span class="stat-number">
                      <?php echo count(array_filter($sample_data, function($item) { return $item['status'] == 'Sedang Diproses'; })); ?>
                  </span>
              </div>
              <div class="stat-item stat-danger">
                  <strong>Ditunda</strong>
                  <span class="stat-number">
                      <?php echo count(array_filter($sample_data, function($item) { return $item['status'] == 'Ditunda'; })); ?>
                  </span>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- Demo Info Modal -->
<div id="demoModal" class="crud-modal">
  <div class="crud-modal-content">
      <div class="crud-modal-header">
          <h2>ℹ️ Demo Mode Information</h2>
          <span class="crud-close" onclick="closeDemoModal()">&times;</span>
      </div>
      
      <div class="crud-modal-body">
          <div style="text-align: center; padding: 20px;">
              <h3 style="color: #004080; margin-bottom: 15px;">🚀 Fitur CRUD Demo</h3>
              <p style="margin-bottom: 15px; line-height: 1.6;">
                  Saat ini sistem berjalan dalam <strong>Demo Mode</strong>. 
                  Semua perubahan data hanya tersimpan sementara dalam session browser.
              </p>
              
              <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; text-align: left;">
                  <h4 style="color: #004080; margin-bottom: 10px;">✨ Fitur yang Tersedia:</h4>
                  <ul style="margin: 0; padding-left: 20px;">
                      <li>➕ Tambah data berkas baru</li>
                      <li>✏️ Edit data berkas existing</li>
                      <li>🗑️ Hapus data berkas</li>
                      <li>📊 Update statistik otomatis</li>
                      <li>🎨 Interface responsive & modern</li>
                  </ul>
              </div>
              
              <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                  <strong>⚠️ Catatan:</strong> Data akan hilang saat browser ditutup atau session berakhir.
              </div>
              
              <button class="crud-btn crud-btn-info" onclick="closeDemoModal()">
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
function showDemoInfo() {
  document.getElementById('demoModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
}

function closeDemoModal() {
  document.getElementById('demoModal').style.display = 'none';
  document.body.style.overflow = 'auto';
}

function confirmDelete(id, nomorBerkas) {
  if (confirm('🗑️ Konfirmasi Hapus\n\nApakah Anda yakin ingin menghapus berkas "' + nomorBerkas + '"?\n\n⚠️ Data yang dihapus tidak dapat dikembalikan!\n\n(Demo Mode - data hanya hilang dari session)')) {
      document.getElementById('deleteId').value = id;
      document.getElementById('deleteForm').submit();
  }
}

// Close modal when clicking outside
window.onclick = function(event) {
  const demoModal = document.getElementById('demoModal');
  if (event.target === demoModal) {
      closeDemoModal();
  }
}
</script>

</body>
</html>
