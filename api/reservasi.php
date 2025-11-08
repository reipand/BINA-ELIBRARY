<?php
include "../db.php";

// Validasi parameter POST
if (isset($_POST['member_id']) && isset($_POST['book_id'])) {
    $member_id = $_POST['member_id'];
    $book_id   = $_POST['book_id'];
    $tanggal   = date("Y-m-d");

    // ambil staf default untuk demo, real-nya bisa disesuaikan
    $staff_id = 1;
    $created_by = 1;

    // insert ke t_loan
    $insertLoan = mysqli_query($conn, "INSERT INTO t_loan (member_id, staff_id, loan_date, status, created_by) 
        VALUES ('$member_id', '$staff_id', '$tanggal', 'Dipinjam', '$created_by')");

    if ($insertLoan) {
        $loan_id = mysqli_insert_id($conn);
        // insert ke detail
        $insertDetail = mysqli_query($conn, "INSERT INTO t_loan_detail (loan_id, book_id, quantity) 
            VALUES ('$loan_id', '$book_id', 1)");

        if ($insertDetail) {
            echo json_encode(["success" => true, "message" => "Reservasi berhasil"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal simpan detail reservasi."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Gagal simpan data pinjam."]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Parameter tidak lengkap (member_id / book_id tidak ditemukan)"]);
}
?>

