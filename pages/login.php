<?php
session_start(); // Start the session
error_reporting(0);
ini_set('display_errors', 0);
include "../db.php"; // Include database connection

// 🔵 Redirect ke dashboard jika pengguna sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];

        $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        $r = mysqli_fetch_assoc($q);

        if ($r && password_verify($password, $r['password'])) {
            $user_id = $r['user_id'];
            $role = $r['role'];

            // Store user info in session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;

            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();

        } else {
            $error_message = "Login gagal. Username atau password salah.";
        }
    } else {
        $error_message = "Parameter username/password belum dikirim";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../assets/img/bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 0.8s ease-out forwards;
        }
        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .login-container h2 {
            margin-bottom: 30px;
            color: #333;
        }
        .error-message {
            color: red;
            margin-bottom: 15px;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: calc(100% - 24px);
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .login-container input:focus {
            outline: none;
            border-color: #5cb85c;
            box-shadow: 0 0 5px rgba(92, 184, 92, 0.3);
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        .login-container button:hover {
            background-color: #4cae4c;
        }
        .logo {
            margin-bottom: 20px;
            max-width: 150px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="../assets/img/logo.png" alt="Logo" class="logo">
        <h2>Login</h2>
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        <form id="loginForm" action="" method="post"> <!-- action kosong karena di-submit ke dirinya sendiri -->
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');

        const minUsernameLength = 4;
        const minPasswordLength = 6;

        loginForm.addEventListener('submit', function(event) {
            const usernameInput = this.querySelector('input[name="username"]');
            const passwordInput = this.querySelector('input[name="password"]');

            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();

            if (username === '' || password === '') {
                alert('Harap masukkan username dan password.');
                event.preventDefault();
            } else if (username.length < minUsernameLength) {
                alert('Username minimal harus ' + minUsernameLength + ' karakter.');
                event.preventDefault();
            } else if (password.length < minPasswordLength) {
                alert('Password minimal harus ' + minPasswordLength + ' karakter.');
                event.preventDefault();
            }
        });
    </script>
</body>
</html>