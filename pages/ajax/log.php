<?php
include_once __DIR__ . '/../../db.php';
$log_exists = $conn->query("SHOW TABLES LIKE 't_log'")->num_rows > 0;
$logs = [];
if ($log_exists) {
  $result = $conn->query("SELECT waktu, aksi, entitas, keterangan FROM t_log ORDER BY waktu DESC LIMIT 100");
} ?>
<?php if (!$log_exists): ?>
  <div class="alert alert-warning">Tabel log (t_log) belum tersedia di database.</div>
<?php else: ?>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Waktu</th><th>Aksi</th><th>Entitas</th><th>Keterangan</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['waktu'] ?></td>
      <td><?= $row['aksi'] ?></td>
      <td><?= $row['entitas'] ?></td>
      <td><?= $row['keterangan'] ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php endif; ?> 