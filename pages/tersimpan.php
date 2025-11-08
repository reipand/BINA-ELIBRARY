<?php
ob_start();
include_once __DIR__ . '/../db.php';

// Cek tabel log
$log_exists = $conn->query("SHOW TABLES LIKE 't_log'")->num_rows > 0;
$logs = [];
if ($log_exists) {
  // Menggunakan prepared statement untuk mengambil log
  $stmt = $conn->prepare("SELECT log_time, activity, log_type, account_id FROM t_log ORDER BY log_time DESC LIMIT 100");
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
  }
  $stmt->close();
}
?>

<h2>Data Tersimpan / Log Aktivitas</h2>

<div class="mb-3">
  <a href="export_log.php?type=excel" class="btn btn-success btn-sm">Export Excel</a>
  <a href="export_log.php?type=pdf" class="btn btn-danger btn-sm">Export PDF</a>
</div>

<?php if (!$log_exists): ?>
  <div class="alert alert-warning">Tabel log (t_log) belum tersedia di database.</div>
<?php endif; ?>

<?php if ($log_exists): ?>
<!-- Tabel statis dikomentari karena akan dimuat oleh AJAX -->
<?php /*
<div class="table-responsive">
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Waktu</th>
        <th>Aktivitas</th>
        <th>Tipe</th>
        <th>User/Account ID</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($logs as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['log_time'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['activity'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['log_type'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['account_id'] ?? '') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
*/ ?>
<?php endif; ?>

<div class="table-responsive" data-ajax-table="ajax/log.php">
  <!-- Konten tabel log akan dimuat di sini oleh AJAX -->
</div>

<?php
$content = ob_get_clean();
include __DIR__.'/layout.php';
?>
