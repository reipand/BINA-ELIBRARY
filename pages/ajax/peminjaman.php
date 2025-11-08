<?php
include_once __DIR__ . '/../../db.php';
$sql = "SELECT l.id, l.loan_date, l.status, m.name as member_name, b.title as book_title
        FROM t_loan l
        JOIN t_member m ON l.member_id = m.account_id
        JOIN t_loan_detail ld ON l.id = ld.loan_id
        JOIN t_book b ON ld.book_id = b.id
        ORDER BY l.loan_date DESC";
$result = $conn->query($sql);
?>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Anggota</th><th>Buku</th><th>Tanggal Pinjam</th><th>Status</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['member_name']) ?></td>
      <td><?= htmlspecialchars($row['book_title']) ?></td>
      <td><?= $row['loan_date'] ?></td>
      <td>
        <?= $row['status'] ?>
        <?php if ($row['status'] == 'Dipinjam'): ?>
          <a href="../peminjaman.php?status=Dikembalikan&id=<?= $row['id'] ?>" class="btn btn-sm btn-success ms-2">Kembalikan</a>
        <?php endif; ?>
      </td>
      <td>
        <a href="../peminjaman.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="../peminjaman.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table> 