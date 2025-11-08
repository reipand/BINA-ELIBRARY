<?php
header('Content-Type: application/json');
include "../db.php";

// Cek apakah semua data terkirim
if (
    isset($_POST['username']) &&
    isset($_POST['password']) &&
    isset($_POST['nama']) &&
    isset($_POST['alamat']) &&
    isset($_POST['phone']) &&
    isset($_POST['nis']) &&
    isset($_POST['kelas']) &&
    isset($_POST['kelamin']) &&
    isset($_POST['tgl_lahir'])
) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $telp     = $_POST['phone'];
    $nis      = $_POST['nis'];
    $kelas    = $_POST['kelas'];
    $kelamin  = $_POST['kelamin'];
    $tgl_lahir= $_POST['tgl_lahir'];

    $hashed = password_hash($password, PASSWORD_DEFAULT); // bcrypt hash

    // Cek apakah username sudah terdaftar
    $stmt = $conn->prepare("SELECT 1 FROM t_account WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Username sudah digunakan."]);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Insert ke t_account
    $stmt = $conn->prepare("INSERT INTO t_account (username, password, role_id) VALUES (?, ?, 3)");
    $stmt->bind_param("ss", $username, $hashed);
    
    if ($stmt->execute()) {
        $account_id = $stmt->insert_id;
        $stmt->close();

        // Insert ke t_member
        $stmt = $conn->prepare("INSERT INTO t_member (account_id, name, address, phone, nis, kelas, kelamin, tgl_lahir, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'non aktif')");
        $stmt->bind_param("isssssss", $account_id, $nama, $alamat, $telp, $nis, $kelas, $kelamin, $tgl_lahir);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Registrasi berhasil. Tunggu validasi admin."]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal menambahkan ke member."]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Gagal registrasi akun."]);
        $stmt->close();
    }
} else {
    echo json_encode(["success" => false, "message" => "Parameter tidak lengkap."]);
}
