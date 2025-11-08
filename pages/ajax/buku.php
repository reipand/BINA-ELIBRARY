<?php
include_once __DIR__ . '/../../db.php';
$result = mysqli_query($conn, "SELECT * FROM t_book ORDER BY book_id DESC");
?>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
      <td><?= htmlspecialchars($row['book_id'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['title'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['author'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['publisher'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['year'] ?? '') ?></td>
      <td>
        <a href="../buku.php?edit=<?= $row['book_id'] ?? '' ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="../buku.php?hapus=<?= $row['book_id'] ?? '' ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table> 