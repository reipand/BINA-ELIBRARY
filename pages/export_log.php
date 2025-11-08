<?php
include_once __DIR__ . '/../db.php';
$type = $_GET['type'] ?? 'excel';
$result = $conn->query("SELECT waktu, aksi, entitas, keterangan FROM t_log ORDER BY waktu DESC LIMIT 100");
if ($type == 'excel') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="log_aktivitas.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Waktu', 'Aksi', 'Entitas', 'Keterangan']);
    while($row = $result->fetch_assoc()) {
        fputcsv($out, [$row['waktu'], $row['aksi'], $row['entitas'], $row['keterangan']]);
    }
    fclose($out);
    exit;
} else {
    // PDF: export HTML (bisa di-print PDF)
    echo '<h2>Log Aktivitas</h2>';
    echo '<table border="1" cellpadding="5" cellspacing="0">';
    echo '<tr><th>Waktu</th><th>Aksi</th><th>Entitas</th><th>Keterangan</th></tr>';
    while($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>'.$row['waktu'].'</td>';
        echo '<td>'.$row['aksi'].'</td>';
        echo '<td>'.$row['entitas'].'</td>';
        echo '<td>'.$row['keterangan'].'</td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<script>window.print()</script>';
    exit;
} 