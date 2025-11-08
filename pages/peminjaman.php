<?php
ob_start();
include_once __DIR__ . '/../db.php';

// Ambil data anggota dan buku untuk dropdown (menggunakan prepared statements)
$anggota_query = $conn->prepare("SELECT account_id, name FROM t_member WHERE status='aktif'");
$anggota_query->execute();
$anggota = $anggota_query->get_result();

$buku_query = $conn->prepare("SELECT book_id, title FROM t_book");
$buku_query->execute();
$buku = $buku_query->get_result();

// Handle tambah peminjaman
if (isset($_POST['tambah'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $staff_id = 1; // default admin
    $created_by = 1;
    
    $conn->begin_transaction();

    try {
        // Insert ke t_loan
        $stmt = $conn->prepare("INSERT INTO t_loan (member_id, staff_id, loan_date, status, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iissi", $member_id, $staff_id, $tanggal, $status, $created_by);
        if ($stmt->execute()) {
            $loan_id = $stmt->insert_id;
            $stmt->close();
            // Insert ke t_loan_detail
            $stmt2 = $conn->prepare("INSERT INTO t_loan_detail (loan_id, book_id, quantity) VALUES (?, ?, 1)");
            $stmt2->bind_param("ii", $loan_id, $book_id);
            if ($stmt2->execute()) {
                 $stmt2->close();
                 $conn->commit();
                 echo '<div class="alert alert-success">Peminjaman berhasil ditambahkan!</div>';
            } else {
                 throw new mysqli_sql_exception("Gagal insert ke t_loan_detail: " . $stmt2->error);
            }
        } else {
             throw new mysqli_sql_exception("Gagal insert ke t_loan: " . $stmt->error);
        }
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        echo '<div class="alert alert-danger">Gagal menambah peminjaman: ' . $e->getMessage() . '</div>';
    }
}

// Handle hapus peminjaman (menggunakan prepared statements dan transaksi)
if (isset($_GET['hapus'])) {
    $loan_id = $_GET['hapus'];
    
    $conn->begin_transaction();

    try {
        // Delete from t_loan_detail first
        $stmt_detail = $conn->prepare("DELETE FROM t_loan_detail WHERE loan_id = ?");
        $stmt_detail->bind_param("i", $loan_id);
        $stmt_detail->execute();
        $stmt_detail->close();

        // Delete from t_loan
        $stmt_loan = $conn->prepare("DELETE FROM t_loan WHERE loan_id = ?");
        $stmt_loan->bind_param("i", $loan_id);
        $stmt_loan->execute();
        $stmt_loan->close();

        $conn->commit();
        echo '<div class="alert alert-danger">Peminjaman berhasil dihapus!</div>';

    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        echo '<div class="alert alert-danger">Gagal menghapus peminjaman: ' . $e->getMessage() . '</div>';
    }
}

// Handle update status (menggunakan prepared statements)
if (isset($_GET['status']) && isset($_GET['id'])) {
    $loan_id = $_GET['id'];
    $status = $_GET['status'];
    $stmt = $conn->prepare("UPDATE t_loan SET status=? WHERE loan_id=?");
    $stmt->bind_param("si", $status, $loan_id);
    $stmt->execute();
    echo '<div class="alert alert-info">Status peminjaman diupdate!</div>';
}

// Handle edit peminjaman (hanya status dan tanggal, buku tidak diubah) - menggunakan prepared statements
$edit_data = null;
if (isset($_GET['edit'])) {
    $loan_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM t_loan WHERE loan_id = ?");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}
if (isset($_POST['update'])) {
    $loan_id = $_POST['loan_id'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE t_loan SET loan_date=?, status=? WHERE loan_id=?");
    $stmt->bind_param("ssi", $tanggal, $status, $loan_id);
    $stmt->execute();
    echo '<div class="alert alert-info">Peminjaman berhasil diupdate!</div>';
}

// Ambil data peminjaman (join) - sudah menggunakan prepared statements
$sql = "SELECT l.loan_id, l.loan_date, l.status, m.name as member_name, b.title as book_title
        FROM t_loan l
        JOIN t_member m ON l.member_id = m.account_id
        JOIN t_loan_detail ld ON l.loan_id = ld.loan_id
        JOIN t_book b ON ld.book_id = b.book_id
        ORDER BY l.loan_id DESC";
$peminjaman_query = $conn->prepare($sql);
$peminjaman_query->execute();
$peminjaman_result = $peminjaman_query->get_result();

?>

<h2>Data Peminjaman</h2>

<!-- Form Tambah/Edit Peminjaman -->
<div class="card mb-3">
  <div class="card-body">
    <form method="post">
      <div class="row">
        <div class="col-md-3">
          <select name="member_id" class="form-control" required <?= $edit_data ? 'disabled' : '' ?>>
            <option value="">Pilih Anggota</option>
            <?php while ($a = $anggota->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($a['account_id'] ?? '') ?>" <?= ($edit_data && ($edit_data['member_id'] ?? '') == ($a['account_id'] ?? '')) ? 'selected' : '' ?>><?= htmlspecialchars($a['name'] ?? '') ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select name="book_id" class="form-control" required <?= $edit_data ? 'disabled' : '' ?>>
            <option value="">Pilih Buku</option>
            <?php while ($b = $buku->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($b['book_id'] ?? '') ?>"><?= htmlspecialchars($b['title'] ?? '') ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2">
          <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($edit_data['loan_date'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="col-md-2">
          <select name="status" class="form-control" required>
            <option value="Dipinjam" <?= (isset($edit_data['status']) && ($edit_data['status'] ?? '') == 'Dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
            <option value="Dikembalikan" <?= (isset($edit_data['status']) && ($edit_data['status'] ?? '') == 'Dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
          </select>
        </div>
        <div class="col-md-2">
          <?php if ($edit_data) : ?>
            <input type="hidden" name="loan_id" value="<?= htmlspecialchars($edit_data['loan_id'] ?? '') ?>">
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="?page=peminjaman" class="btn btn-secondary">Batal</a>
          <?php else : ?>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive" data-ajax-table="ajax/peminjaman.php">
  <!-- Tabel peminjaman akan dimuat di sini oleh AJAX -->
</div>

<!-- Tabel statis (akan dihapus atau dikelola oleh AJAX) -->
<?php /*
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Anggota</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $peminjaman_result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['loan_id'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['member_name'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['book_title'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['loan_date'] ?? '') ?></td>
        <td>
          <?= htmlspecialchars($row['status'] ?? '') ?>
          <?php if (($row['status'] ?? '') == 'Dipinjam'): ?>
            <a href="?page=peminjaman&status=Dikembalikan&id=<?= htmlspecialchars($row['loan_id'] ?? '') ?>" class="btn btn-sm btn-success ms-2">Kembalikan</a>
          <?php endif; ?>
        </td>
        <td>
          <a href="?page=peminjaman&edit=<?= htmlspecialchars($row['loan_id'] ?? '') ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="?page=peminjaman&hapus=<?= htmlspecialchars($row['loan_id'] ?? '') ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus peminjaman ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
*/ ?>

<?php
$content = ob_get_clean();
include __DIR__.'/layout.php';
?>
