<?php
include "../db.php";

$data = [];
$q = mysqli_query($conn, "SELECT book_id, title, author, stock FROM t_book");

while ($r = mysqli_fetch_assoc($q)) {
    $data[] = $r;
}

echo json_encode($data);
?>
