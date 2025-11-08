<?php
ob_start();
include_once __DIR__ . '/../db.php';

// Handle tambah pengguna
if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $query = $conn->prepare("INSERT INTO t_account (username, password, role_id) VALUES (?, ?, ?)");
    $query->bind_param("ssi", $username, $hashed, $role_id);
    $query->execute();
    echo '<div class="alert alert-success">Pengguna berhasil ditambahkan!</div>';
}

// Handle hapus pengguna
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Start transaction (optional but good practice)
    $conn->begin_transaction();

    try {
        // Delete related entries in t_log first
        $query_log = $conn->prepare("DELETE FROM t_log WHERE account_id = ?");
        $query_log->bind_param("i", $id);
        $query_log->execute();

        // Now delete the account from t_account
        $query_account = $conn->prepare("DELETE FROM t_account WHERE account_id = ?");
        $query_account->bind_param("i", $id);
        $query_account->execute();

        // Commit transaction
        $conn->commit();

        echo '<div class="alert alert-danger">Pengguna berhasil dihapus!</div>';

    } catch (mysqli_sql_exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo '<div class="alert alert-danger">Gagal menghapus pengguna: ' . $e->getMessage() . '</div>';
    }
}

// Handle edit pengguna (update)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role_id = $_POST['role_id'];
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = $conn->prepare("UPDATE t_account SET username=?, password=?, role_id=? WHERE account_id=?");
        $query->bind_param("ssii", $username, $hashed, $role_id, $id);
    } else {
        $query = $conn->prepare("UPDATE t_account SET username=?, role_id=? WHERE account_id=?");
        $query->bind_param("sii", $username, $role_id, $id);
    }
    $query->execute();
    echo '<div class="alert alert-info">Pengguna berhasil diupdate!</div>';
}

// Handle konfirmasi pengguna baru
if (isset($_GET['konfirmasi'])) {
    $id = $_GET['konfirmasi'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Update status konfirmasi
        $query = $conn->prepare("UPDATE t_account SET is_confirmed = 1 WHERE account_id = ?");
        $query->bind_param("i", $id);
        $query->execute();
        
        // Cek role pengguna yang dikonfirmasi
        $check_role = $conn->prepare("SELECT role_id FROM t_account WHERE account_id = ?");
        $check_role->bind_param("i", $id);
        $check_role->execute();
        $role_result = $check_role->get_result();
        
        if ($role_result->num_rows > 0) {
            $role_data = $role_result->fetch_assoc();
            
            // Hanya untuk role anggota (role_id = 3)
            if ($role_data['role_id'] == 3) {
                // Cek apakah sudah ada di t_member
                $check_member = $conn->prepare("SELECT COUNT(*) FROM t_member WHERE account_id = ?");
                $check_member->bind_param("i", $id);
                $check_member->execute();
                $member_exists = $check_member->get_result()->fetch_row()[0] > 0;

                if ($member_exists) {
                    // Update status menjadi aktif
                    $update_member = $conn->prepare("UPDATE t_member SET status='aktif' WHERE account_id = ?");
                    $update_member->bind_param("i", $id);
                    $update_member->execute();
                } else {
                    // Insert sebagai anggota aktif
                    $insert_member = $conn->prepare("INSERT INTO t_member (account_id, status) VALUES (?, 'aktif')");
                    $insert_member->bind_param("i", $id);
                    $insert_member->execute();
                }
                
                $conn->commit();
                echo '<div class="alert alert-success">Pengguna berhasil dikonfirmasi dan diaktifkan sebagai anggota!</div>';
            } else {
                $conn->commit();
                echo '<div class="alert alert-success">Pengguna berhasil dikonfirmasi!</div>';
            }
        }
        
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        echo '<div class="alert alert-danger">Gagal mengonfirmasi pengguna: ' . $e->getMessage() . '</div>';
    }
}

// Handle konfirmasi pengguna baru
if (isset($_GET['konfirmasi'])) {
    $id = $_GET['konfirmasi'];
    $query = $conn->prepare("UPDATE t_account SET is_confirmed = 1 WHERE account_id = ?");
    $query->bind_param("i", $id);
    if ($query->execute()) {
        echo '<div class="alert alert-success">Pengguna berhasil dikonfirmasi!</div>';
    } else {
        echo '<div class="alert alert-danger">Gagal mengonfirmasi pengguna.</div>';
    }
}

// Ambil data pengguna untuk edit jika ada parameter edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    // Juga ambil status dari t_member saat mengambil data edit
    $result_edit = $conn->prepare("SELECT a.*, m.status FROM t_account a LEFT JOIN t_member m ON a.account_id = m.account_id WHERE a.account_id = ?");
    $result_edit->bind_param("i", $id);
    $result_edit->execute();
    $edit_data = $result_edit->get_result()->fetch_assoc();
}

// Ambil data pengguna dengan join ke t_member untuk status
$result = mysqli_query($conn, "
    SELECT 
        a.account_id, 
        a.username, 
        a.role_id, 
        a.password,
        a.is_confirmed,
        m.status AS member_status 
    FROM t_account a 
    LEFT JOIN t_member m ON a.account_id = m.account_id 
    ORDER BY a.account_id DESC
");
?>
<div class="card mb-3">
  <div class="card-body">
    <form method="post">
      <div class="row">
        <div class="col-md-3">
          <input type="text" name="username" class="form-control" placeholder="Username" value="<?= $edit_data['username'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
          <input type="password" name="password" class="form-control" placeholder="Password <?= $edit_data ? '(kosongkan jika tidak diubah)' : '' ?>">
        </div>
        <div class="col-md-2">
          <select name="role_id" class="form-control" required>
            <option value="1" <?= (isset($edit_data['role_id']) && $edit_data['role_id'] == 1) ? 'selected' : '' ?>>Admin</option>
            <option value="2" <?= (isset($edit_data['role_id']) && $edit_data['role_id'] == 2) ? 'selected' : '' ?>>Petugas</option>
            <option value="3" <?= (isset($edit_data['role_id']) && $edit_data['role_id'] == 3) ? 'selected' : '' ?>>Anggota</option>
          </select>
        </div>
        <div class="col-md-2">
          <?php if ($edit_data) : ?>
            <input type="hidden" name="id" value="<?= $edit_data['account_id'] ?>">
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="?page=pengguna" class="btn btn-secondary">Batal</a>
            <?php if (isset($edit_data['member_status']) && $edit_data['member_status'] == 'non aktif') : ?>
              <a href="?page=pengguna&aktifkan=<?= $edit_data['account_id'] ?>" class="btn btn-sm btn-success mt-2" onclick="return confirm('Yakin ingin mengaktifkan pengguna ini?')">Aktifkan Akun</a>
            <?php endif; ?>
          <?php else : ?>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</div>

<h2>Data Pengguna (Akun)</h2>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role ID</th>
            <th>Password (hashed)</th>
            <th>Status Anggota</th>
            <th>Konfirmasi</th>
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
                    <?php if (isset($row['member_status'])): ?>
                        <span class="badge bg-<?= ($row['member_status'] == 'aktif') ? 'success' : 'danger' ?>">
                            <?= htmlspecialchars($row['member_status']) ?>
                        </span>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($row['is_confirmed'] == 0): ?>
                        <span class="badge bg-warning">Belum</span>
                        <a href="?page=pengguna&konfirmasi=<?= $row['account_id'] ?>" 
                           class="btn btn-sm btn-success ms-2" 
                           onclick="return confirm('Yakin ingin mengonfirmasi pengguna ini?')">
                           Konfirmasi
                        </a>
                    <?php else: ?>
                        <span class="badge bg-success">Sudah</span>
                    <?php endif; ?>
                </td>
                <td>
                  <a href="?page=pengguna&edit=<?= $row['account_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="?page=pengguna&hapus=<?= $row['account_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
                  <?php if (isset($row['member_status']) && $row['member_status'] == 'non aktif') : ?>
                    <a href="?page=pengguna&aktifkan=<?= $row['account_id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin mengaktifkan pengguna ini?')">Aktifkan</a>
                  <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__.'/layout.php';
?>