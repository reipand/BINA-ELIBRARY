<?php
include_once __DIR__ . '/db.php';
$anggota_baru = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM t_member WHERE status='non aktif'"))[0];
$pinjam_aktif = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM t_loan WHERE status='Dipinjam'"))[0];
header('Content-Type: application/json');
echo json_encode([
  'anggota_baru' => (int)$anggota_baru,
  'pinjam_aktif' => (int)$pinjam_aktif
]); 