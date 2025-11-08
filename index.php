<?php
session_start(); // Start the session

// Include database connection
require_once 'db.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['account_id']); // Check if account_id is set in session

// If user is not logged in, redirect to the login page
if (!$is_logged_in) {
    header('Location: pages/login.php');
    exit(); // Stop further execution
}

// If logged in, determine the page from GET parameter, default to dashboard
$page = $_GET['page'] ?? 'dashboard';

// Validate allowed pages (add login to allowed pages if you want to access it while logged in)
$allowed_pages = ['dashboard','anggota','pengguna','buku','tersimpan','laporan','peminjaman', 'logout']; // Added logout
if (!in_array($page, $allowed_pages) || !file_exists("pages/$page.php")) {
    $page = 'dashboard'; // Redirect to dashboard if page is invalid
}

// Include the requested page content into a variable using output buffering
ob_start();

$page_path = "pages/$page.php";

if (file_exists($page_path)) {
    include $page_path;
} else {
    // This else should ideally not be reached if logic above is correct, but as a fallback
    echo "<h3>Halaman tidak ditemukan</h3>";
}

$content = ob_get_clean();

// Include the layout file which will use the $content variable
include "pages/layout.php";

?>