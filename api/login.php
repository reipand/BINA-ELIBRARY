<?php
error_reporting(0);
ini_set('display_errors', 0);
// header('Content-Type: application/json'); // Remove this header for displaying HTML
include "../db.php";

// Check if the request method is POST to process login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Ambil akun berdasarkan username saja
        $q = mysqli_query($conn, "SELECT * FROM t_account WHERE username='$username'");
        $r = mysqli_fetch_assoc($q);

        if ($r && password_verify($password, $r['password'])) {
            $account_id = $r['account_id'];
            $role_id = $r['role_id'];

            if ($role_id == 3) {
                $cek_member = mysqli_query($conn, "SELECT * FROM t_member WHERE account_id='$account_id' AND status='aktif'");
                if (mysqli_num_rows($cek_member) > 0) {
                    $member = mysqli_fetch_assoc($cek_member);
                    echo json_encode([
                        "success" => true,
                        "account_id" => $account_id,
                        "member_id" => $member['member_id']
                    ]);
                } else {
                    echo json_encode([
                        "success" => false,
                        "message" => "Akun belum aktif oleh admin."
                    ]);
                }
            } else {
                echo json_encode([
                    "success" => true,
                    "account_id" => $account_id
                ]);
            }
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Login gagal. Username atau password salah."
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Parameter username/password belum dikirim"
        ]);
    }
} else {
    // If not a POST request, display the login form
    echo json_encode([
        "success" => false,
        "message" => "Metode request tidak valid"
    ]);
}
?>
