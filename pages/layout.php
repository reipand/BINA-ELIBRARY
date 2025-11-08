<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'dashboard';
$role_id = $_SESSION['role_id'] ?? 1;
$role_name = $role_id == 1 ? 'Admin' : ($role_id == 2 ? 'Petugas' : '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusAPI - <?= ucfirst($page) ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="active">
            <div class="sidebar-header">
                <h3>PerpusAPI</h3>
            </div>
            
            <ul class="list-unstyled components">
                <li class="<?= $page == 'dashboard' ? 'active' : '' ?>">
                    <a href="?page=dashboard"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="<?= $page == 'anggota' ? 'active' : '' ?>">
                    <a href="?page=anggota"><i class="fas fa-users"></i> Anggota</a>
                </li>
                <?php if ($role_id <= 2): ?>
                <li class="<?= $page == 'pengguna' ? 'active' : '' ?>">
                    <a href="?page=pengguna"><i class="fas fa-user-cog"></i> Pengguna</a>
                </li>
                <?php endif; ?>
                <li class="<?= $page == 'buku' ? 'active' : '' ?>">
                    <a href="?page=buku"><i class="fas fa-book"></i> Buku</a>
                </li>
                <li class="<?= $page == 'peminjaman' ? 'active' : '' ?>">
                    <a href="?page=peminjaman"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
                </li>
                <li class="<?= $page == 'laporan' ? 'active' : '' ?>">
                    <a href="?page=laporan"><i class="fas fa-chart-bar"></i> Laporan</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <button type="button" id="sidebarCollapse" class="btn btn-primary">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ms-auto">
                    <span class="navbar-text">
                        Logged in as: <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></strong>
                        (<?= $role_name ?>)
                    </span>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid p-4">
                <?php if (!empty($messages)): ?>
                <div class="alert-messages">
                    <?php foreach ($messages as $msg): ?>
                    <div class="alert alert-<?= $msg['type'] ?>">
                        <?= $msg['text'] ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?= $content ?? '' ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
    $(document).ready(function () {
        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
            $('#content').toggleClass('active');
        });
    });
    </script>
    
    <!-- Global AJAX Modal container -->
    <div class="modal fade" id="globalAjaxModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="globalAjaxModalTitle">Memuat...</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="globalAjaxModalBody">
            <div class="text-center py-5">Memuat konten...</div>
          </div>
        </div>
      </div>
    </div>

    <script>
    // Helper untuk membuka modal dan memuat konten AJAX
    window.openAjaxModal = function(url, title) {
        const modalEl = document.getElementById('globalAjaxModal');
        const modal = new bootstrap.Modal(modalEl);
        document.getElementById('globalAjaxModalTitle').textContent = title || 'Detail';
        document.getElementById('globalAjaxModalBody').innerHTML = '<div class="text-center py-5">Memuat konten...</div>';

        // Sertakan CSRF token jika tersedia (lihat pages/security.php)
        const csrfToken = (window.__CSRF_TOKEN__) || '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>';

        fetch(url, {
            headers: csrfToken ? { 'X-CSRF-Token': csrfToken } : {}
        })
          .then(r => r.text())
          .then(html => {
              document.getElementById('globalAjaxModalBody').innerHTML = html;
          })
          .catch(err => {
              document.getElementById('globalAjaxModalBody').innerHTML = '<div class="alert alert-danger">Gagal memuat: ' + (err?.message || err) + '</div>';
          });

        modal.show();
    };

    // Delegasi klik untuk elemen yang ingin dibuka di modal
    document.addEventListener('click', function(e) {
        const target = e.target.closest('[data-ajax-modal], .ajax-modal');
        if (!target) return;
        const url = target.getAttribute('data-ajax-modal') || target.getAttribute('href');
        if (!url) return;
        e.preventDefault();
        const title = target.getAttribute('data-title') || target.getAttribute('title') || target.textContent.trim() || 'Detail';
        // Normalisasi path relatif
        const absoluteUrl = url.startsWith('http') ? url : (url.startsWith('/') ? url : ('/pages/ajax/' + url.replace(/^\/?pages\/?ajax\/?/, '')));
        window.openAjaxModal(absoluteUrl, title);
    }, false);
    </script>
    
    <!-- Midtrans Snap.js (Sandbox) -->
    <?php
    // Expose Midtrans client key from env or fallback config file if present
    $midtransClientKey = getenv('MIDTRANS_CLIENT_KEY');
    if (!$midtransClientKey) {
        $cfgPath = __DIR__ . '/../secure/midtrans_config.php';
        if (file_exists($cfgPath)) {
            $cfg = include $cfgPath; // returns array
            $midtransClientKey = $cfg['client_key'] ?? '';
        }
    }
    if (!empty($midtransClientKey)) : ?>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="<?= htmlspecialchars($midtransClientKey) ?>"></script>
    <?php endif; ?>
</body>
</html>