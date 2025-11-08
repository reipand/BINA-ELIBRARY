<?php
ob_start();
include_once __DIR__ . '/../db.php';

// Handle tambah anggota
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    $kelamin = $_POST['kelamin'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $status = $_POST['status'];
    $query = $conn->prepare("INSERT INTO t_member (name, address, phone, nis, kelas, kelamin, tgl_lahir, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $query->bind_param("ssssssss", $nama, $alamat, $telepon, $nis, $kelas, $kelamin, $tgl_lahir, $status);
    $query->execute();
    echo '<div class="alert alert-success">Anggota berhasil ditambahkan!</div>';
}

// Handle hapus anggota
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus']; // account_id dari anggota yang dihapus
    
    // Start transaction
    $conn->begin_transaction();

    try {
        // Get loan IDs associated with this member
        $get_loan_ids_query = $conn->prepare("SELECT id FROM t_loan WHERE member_id = ?");
        $get_loan_ids_query->bind_param("i", $id);
        $get_loan_ids_query->execute();
        $loan_ids_result = $get_loan_ids_query->get_result();
        $loan_ids = [];
        while ($row = $loan_ids_result->fetch_assoc()) {
            $loan_ids[] = $row['id'];
        }

        // Delete related entries in t_loan_detail
        if (!empty($loan_ids)) {
            $placeholders = implode(',', array_fill(0, count($loan_ids), '?'));
            $delete_loan_detail_query = $conn->prepare("DELETE FROM t_loan_detail WHERE loan_id IN ($placeholders)");
            $types = str_repeat('i', count($loan_ids));
            $delete_loan_detail_query->bind_param($types, ...$loan_ids);
            $delete_loan_detail_query->execute();
        }

        // Delete related entries in t_loan
        $delete_loan_query = $conn->prepare("DELETE FROM t_loan WHERE member_id = ?");
        $delete_loan_query->bind_param("i", $id);
        $delete_loan_query->execute();

        // Now delete the member from t_member
        $delete_member_query = $conn->prepare("DELETE FROM t_member WHERE account_id = ?");
        $delete_member_query->bind_param("i", $id);
        $delete_member_query->execute();

        // Commit transaction
        $conn->commit();

        echo '<div class="alert alert-danger">Anggota berhasil dihapus beserta data peminjamannya.</div>';

    } catch (mysqli_sql_exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo '<div class="alert alert-danger">Gagal menghapus anggota: ' . $e->getMessage() . '</div>';
    }
}

// Handle edit anggota (update)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    $kelamin = $_POST['kelamin'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $status = $_POST['status'];
    $query = $conn->prepare("UPDATE t_member SET name=?, address=?, phone=?, nis=?, kelas=?, kelamin=?, tgl_lahir=?, status=? WHERE account_id=?");
    $query->bind_param("ssssssssi", $nama, $alamat, $telepon, $nis, $kelas, $kelamin, $tgl_lahir, $status, $id);
    $query->execute();
    echo '<div class="alert alert-info">Anggota berhasil diupdate!</div>';
}

// Konfirmasi anggota
if (isset($_GET['konfirmasi'])) {
    $id = $_GET['konfirmasi'];
    $stmt = $conn->prepare("UPDATE t_member SET status='aktif' WHERE account_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo '<div class="alert alert-success">Anggota berhasil dikonfirmasi dan diaktifkan!</div>';
}

// Ambil data anggota untuk edit jika ada parameter edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result_edit = $conn->prepare("SELECT * FROM t_member WHERE account_id = ?");
    $result_edit->bind_param("i", $id);
    $result_edit->execute();
    $edit_data = $result_edit->get_result()->fetch_assoc();
}

$result = mysqli_query($conn, "SELECT * FROM t_member ORDER BY account_id DESC");
?>
<div class="card mb-3">
  <div class="card-body">
    <form method="post">
      <div class="row">
        <div class="col-md-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama" value="<?= $edit_data['name'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
          <input type="text" name="alamat" class="form-control" placeholder="Alamat" value="<?= $edit_data['address'] ?? '' ?>" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="telepon" class="form-control" placeholder="Telepon" value="<?= $edit_data['phone'] ?? '' ?>" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="nis" class="form-control" placeholder="NIS" value="<?= $edit_data['nis'] ?? '' ?>">
        </div>
        <div class="col-md-2">
          <input type="text" name="kelas" class="form-control" placeholder="Kelas" value="<?= $edit_data['kelas'] ?? '' ?>">
        </div>
        <div class="col-md-2">
          <select name="kelamin" class="form-control">
            <option value="">Kelamin</option>
            <option value="L" <?= (isset($edit_data['kelamin']) && $edit_data['kelamin'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= (isset($edit_data['kelamin']) && $edit_data['kelamin'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>
        <div class="col-md-2">
          <input type="date" name="tgl_lahir" class="form-control" placeholder="Tanggal Lahir" value="<?= $edit_data['tgl_lahir'] ?? '' ?>">
        </div>
        <div class="col-md-2">
          <select name="status" class="form-control" required>
            <option value="aktif" <?= (isset($edit_data['status']) && $edit_data['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="non aktif" <?= (isset($edit_data['status']) && $edit_data['status'] == 'non aktif') ? 'selected' : '' ?>>Non Aktif</option>
          </select>
        </div>
        <div class="col-md-2">
          <?php if ($edit_data) : ?>
            <input type="hidden" name="id" value="<?= $edit_data['account_id'] ?>">
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="?page=anggota" class="btn btn-secondary">Batal</a>
          <?php else : ?>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</div>
<div class="table-responsive" data-ajax-table="ajax/anggota.php"></div>

<h2>Data Anggota</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= htmlspecialchars($row['account_id'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['nis'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['kelas'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['kelamin'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['tgl_lahir'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['address'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['status'] ?? '') ?>
                  <?php if (($row['status'] ?? '') == 'non aktif'): ?>
                    <a href="?page=anggota&konfirmasi=<?= $row['account_id'] ?>" class="btn btn-sm btn-success ms-2">Konfirmasi</a>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="?page=anggota&edit=<?= $row['account_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="?page=anggota&hapus=<?= $row['account_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__.'/layout.php';
?>
