<?php
ob_start();
include_once __DIR__ . '/../db.php';

// Filter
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

$sql = "SELECT l.loan_id, l.loan_date, l.status, m.name as member_name, b.title as book_title
        FROM t_loan l
        JOIN t_member m ON l.member_id = m.account_id
        JOIN t_loan_detail ld ON l.loan_id = ld.loan_id
        JOIN t_book b ON ld.book_id = b.book_id
        $where_sql
        ORDER BY l.loan_date DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Laporan Peminjaman & Pengembalian</h2>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" class="row g-3 mb-3">
      <input type="hidden" name="page" value="laporan">
      <div class="col-md-3">
        <label>Dari Tanggal</label>
        <input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($_GET['dari'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($_GET['sampai'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="">Semua</option>
          <option value="Dipinjam" <?= (($_GET['status'] ?? '') == 'Dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
          <option value="Dikembalikan" <?= (($_GET['status'] ?? '') == 'Dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
        </select>
      </div>
      <div class="col-md-3 align-self-end">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        <a href="?page=laporan" class="btn btn-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="mb-3">
  <a href="export_laporan.php?type=excel&dari=<?=urlencode($_GET['dari']??'')?>&sampai=<?=urlencode($_GET['sampai']??'')?>&status=<?=urlencode($_GET['status']??'') ?>" class="btn btn-success btn-sm">Export Excel</a>
  <a href="export_laporan.php?type=pdf&dari=<?=urlencode($_GET['dari']??'')?>&sampai=<?=urlencode($_GET['sampai']??'')?>&status=<?=urlencode($_GET['status']??'') ?>" class="btn btn-danger btn-sm">Export PDF</a>
</div>

<div class="table-responsive" data-ajax-table="ajax/laporan.php">
  <!-- Tabel laporan akan dimuat di sini oleh AJAX -->
  <?php /*
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Anggota</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['loan_id'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['member_name'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['book_title'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['loan_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['status'] ?? '') ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  */ ?>
</div>

<?php
$content = ob_get_clean();
include __DIR__.'/layout.php';
?>
