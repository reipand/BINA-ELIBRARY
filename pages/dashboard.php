<?php
ob_start(); 
include_once __DIR__ . '/../db.php';

// Hitung total data sederhana (menggunakan prepared statements)
$total_anggota_query = $conn->prepare("SELECT COUNT(*) FROM users WHERE role='user'");
$total_anggota_query->execute();
$total_anggota = $total_anggota_query->get_result()->fetch_row()[0];

$total_pengguna_query = $conn->prepare("SELECT COUNT(*) FROM users");
$total_pengguna_query->execute();
$total_pengguna = $total_pengguna_query->get_result()->fetch_row()[0];

$total_buku_query = $conn->prepare("SELECT COUNT(*) FROM books");
$total_buku_query->execute();
$total_buku = $total_buku_query->get_result()->fetch_row()[0];

$total_pinjaman_query = $conn->prepare("SELECT COUNT(*) FROM loans");
$total_pinjaman_query->execute();
$total_pinjaman = $total_pinjaman_query->get_result()->fetch_row()[0];

// Notifikasi anggota baru (prepared statement)
$anggota_baru_stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE status = 'inactive' AND role = 'user'");
$anggota_baru_stmt->execute();
$anggota_baru = $anggota_baru_stmt->get_result()->fetch_row()[0];
// Notifikasi peminjaman aktif (menggunakan prepared statements)
$pinjam_aktif_query = $conn->prepare("SELECT COUNT(*) FROM loans WHERE status='ongoing'");
$pinjam_aktif_query->execute();
$pinjam_aktif = $pinjam_aktif_query->get_result()->fetch_row()[0];

// Ambil data peminjaman 7 hari terakhir untuk chart (menggunakan prepared statements)
$loan_data_7days = [];
$labels = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-" . $i . " days"));
    $labels[] = date('M d', strtotime($date));
    $query = $conn->prepare("SELECT COUNT(*) FROM loans WHERE DATE(loan_date) = ?");
    $query->bind_param("s", $date);
    $query->execute();
    $count = $query->get_result()->fetch_row()[0];
    $loan_data_7days[] = $count;
}

// Ambil 10 peminjaman terakhir untuk tabel (menggunakan prepared statements)
$recent_loans_query = $conn->prepare(
    "SELECT 
        l.loan_id, 
        l.loan_date, 
        u.full_name as member_name, 
        b.title as book_title, 
        l.status 
    FROM 
        loans l 
    JOIN 
        users u ON l.user_id = u.user_id 
    JOIN 
        books b ON l.book_id = b.book_id 
    ORDER BY 
        l.loan_date DESC 
    LIMIT 10"
);
$recent_loans_query->execute();
$recent_loans_result = $recent_loans_query->get_result();
$recent_loans = [];
while ($row = $recent_loans_result->fetch_assoc()) {
    $recent_loans[] = $row;
}
?>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

<link rel="stylesheet" href="/assets/style.css">
<div id="notif-box"></div>
<h2 class="page-title">Dashboard</h2>
<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white mb-3">
      <div class="card-body">
        <h5 class="card-title">Total Anggota</h5>
        <p class="card-text fs-2"><i class="fas fa-users"></i> <?= $total_anggota ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white mb-3">
      <div class="card-body">
        <h5 class="card-title">Total Pengguna</h5>
        <p class="card-text fs-2"><i class="fas fa-user-tie"></i> <?= $total_pengguna ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-warning text-dark mb-3">
      <div class="card-body">
        <h5 class="card-title">Total Buku</h5>
        <p class="card-text fs-2"><i class="fas fa-book"></i> <?= $total_buku ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-danger text-white mb-3">
      <div class="card-body">
        <h5 class="card-title">Total Pinjaman</h5>
        <p class="card-text fs-2"><i class="fas fa-exchange-alt"></i> <?= $total_pinjaman ?></p>
      </div>
    </div>
  </div>
</div>

<?php if ($pinjam_aktif > 0): ?>
  <div class="alert alert-info"><i class="fas fa-book-reader"></i> Ada <b><?= $pinjam_aktif ?></b> peminjaman yang masih aktif (belum dikembalikan).</div>
<?php endif; ?>

<!-- Aktivitas Peminjaman -->
<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">Aktivitas Peminjaman (7 Hari Terakhir)</div>
      <div class="card-body">
        <canvas id="loanActivityChart"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">Notifikasi</div>
      <div class="card-body">
        Memuat notifikasi...
      </div>
    </div>
  </div>
</div>

<!-- 10 Peminjaman Terakhir -->
<div class="card mt-4">
  <div class="card-header">10 Peminjaman Terakhir</div>
  <div class="card-body">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($recent_loans) > 0): ?>
          <?php foreach ($recent_loans as $loan): ?>
            <tr>
              <td><?= htmlspecialchars(date('d M Y', strtotime($loan['loan_date'] ?? ''))) ?></td>
              <td><?= htmlspecialchars($loan['member_name'] ?? '') ?></td>
              <td><?= htmlspecialchars($loan['book_title'] ?? '') ?></td>
              <td><span class="badge bg-<?= (($loan['status'] ?? '') == 'returned') ? 'success' : (($loan['status'] ?? '') == 'late' ? 'danger' : 'warning') ?>"><?= htmlspecialchars($loan['status'] ?? '') ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center">Belum ada data peminjaman.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const ctx = document.getElementById('loanActivityChart').getContext('2d');
  const loanActivityChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($labels) ?>,
      datasets: [{
        label: 'Jumlah Peminjaman',
        data: <?= json_encode($loan_data_7days) ?>,
        backgroundColor: 'rgba(54, 162, 235, 0.5)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      }
    }
  });
});
</script>
<?php
$content = ob_get_clean(); // 🔥 Tutup buffering dan simpan ke variabel $content
include __DIR__.'/layout.php'; // Masukkan layout template
?>
