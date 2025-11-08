<?php
include_once __DIR__ . '/../../db.php';

// Ambil data pengguna dengan join ke t_member untuk status
$result = mysqli_query($conn, "SELECT a.account_id, a.username, a.role_id, a.password, m.status FROM t_account a LEFT JOIN t_member m ON a.account_id = m.account_id ORDER BY a.account_id DESC");
?>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Role ID</th>
      <th>Password (hashed)</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
      <td><?= htmlspecialchars($row['account_id']) ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><?= htmlspecialchars($row['role_id']) ?></td>
      <td><?= htmlspecialchars($row['password']) ?></td>
      <td>
          <?php if (isset($row['status'])): // Hanya tampilkan status jika ada data member yang terhubung ?>
              <span class="badge bg-<?= ($row['status'] == 'aktif') ? 'success' : 'danger' ?>">
                  <?= htmlspecialchars($row['status']) ?>
              </span>
          <?php else: ?>
              N/A
          <?php endif; ?>
      </td>
      <td>
        <a href="../pengguna.php?edit=<?= $row['account_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="../pengguna.php?hapus=<?= $row['account_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
        <?php if (isset($row['status']) && $row['status'] == 'non aktif') : // Tombol aktifkan hanya untuk member non aktif ?>
          <a href="../pengguna.php?aktifkan=<?= $row['account_id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin mengaktifkan pengguna ini?')">Aktifkan</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table> 