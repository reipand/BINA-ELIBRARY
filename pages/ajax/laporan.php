<?php
include_once __DIR__ . '/../../db.php';
$where = [];
$params = [];
$types = '';
if (!empty($_GET['dari'])) {
    $where[] = 'l.loan_date >= ?';
    $params[] = $_GET['dari'];
    $types .= 's';
}
if (!empty($_GET['sampai'])) {
    $where[] = 'l.loan_date <= ?';
    $params[] = $_GET['sampai'];
    $types .= 's';
}
if (!empty($_GET['status'])) {
    $where[] = 'l.status = ?';
    $params[] = $_GET['status'];
    $types .= 's';
}
$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$sql = "SELECT l.id, l.loan_date, l.status, m.name as member_name, b.title as book_title
        FROM t_loan l
        JOIN t_member m ON l.member_id = m.account_id
        JOIN t_loan_detail ld ON l.id = ld.loan_id
        JOIN t_book b ON ld.book_id = b.id
        $where_sql
        ORDER BY l.loan_date DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Anggota</th><th>Buku</th><th>Tanggal Pinjam</th><th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['member_name']) ?></td>
      <td><?= htmlspecialchars($row['book_title']) ?></td>
      <td><?= $row['loan_date'] ?></td>
      <td><?= $row['status'] ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table> 