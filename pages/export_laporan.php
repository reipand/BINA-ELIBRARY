<?php
include_once __DIR__ . '/../db.php';
$type = $_GET['type'] ?? 'excel';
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

if ($type == 'excel') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="laporan_peminjaman.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Anggota', 'Buku', 'Tanggal Pinjam', 'Status']);
    while($row = $result->fetch_assoc()) {
        fputcsv($out, [$row['loan_id'], $row['member_name'], $row['book_title'], $row['loan_date'], $row['status']]);
    }
    fclose($out);
    exit;
} else {
    // PDF: export HTML (bisa di-print PDF)
    echo '<h2>Laporan Peminjaman & Pengembalian</h2>';
    echo '<table border="1" cellpadding="5" cellspacing="0">';
    echo '<tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Tanggal Pinjam</th><th>Status</th></tr>';
    while($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>'.$row['loan_id'].'</td>';
        echo '<td>'.htmlspecialchars($row['member_name']).'</td>';
        echo '<td>'.htmlspecialchars($row['book_title']).'</td>';
        echo '<td>'.$row['loan_date'].'</td>';
        echo '<td>'.$row['status'].'</td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<script>window.print()</script>';
    exit;
} 