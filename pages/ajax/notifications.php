<?php
include_once __DIR__ . '/../../db.php';

// Query to count new members (status = 'non aktif')
$query = mysqli_query($conn, "SELECT COUNT(*) as new_members_count FROM t_member WHERE status='non aktif'");
$result = mysqli_fetch_assoc($query);

// Prepare JSON response
header('Content-Type: application/json');
echo json_encode([
    'new_members_count' => (int)($result['new_members_count'] ?? 0),
    'message' => 'Ada ' . ($result['new_members_count'] ?? 0) . ' anggota baru yang belum dikonfirmasi!' // Optional message
]);

?> 