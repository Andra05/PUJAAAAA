<?php
session_start();
include '../auth/db_connect.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username atau Email sudah terdaftar.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insertStmt->bind_param("sss", $username, $email, $passwordHash);
            if ($insertStmt->execute()) {
                $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
                header("Location: /test/auth/login.php");
                exit;
            } else {
                $error = "Terjadi kesalahan: " . $conn->error;
            }
            $insertStmt->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Rekominasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
            background-image: radial-gradient(#dcdcec 1px, transparent 1px);
            background-size: 24px 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px 35px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .auth-card h4 {
            margin-top: 30px;
            font-size: 1.3rem;
            font-weight: 500;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .auth-card p {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #3a3a3a;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
            padding: 10px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 0.15rem rgba(105, 108, 255, 0.25);
        }

        .btn-primary {
            background-color: #696cff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #5a5fcf;
        }

        .bottom-link {
            font-size: 0.9rem;
        }

        .bottom-link a {
            color: #696cff;
            font-weight: 500;
            text-decoration: none;
        }

        .bottom-link a:hover {
            text-decoration: underline;
        }

        .text-start {
            text-align: left !important;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="text-center mb-4">
        <img src="../assets/img/LOGO.png" alt="Logo" style="height: 50px;">
    </div>

    <div class="text-start mb-4">
        <h4>Registrasi Akun</h4>
        <p>Silakan buat akun kamu untuk memulai</p>
    </div>

    <?php if (isset($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nama Pengguna</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan nama pengguna" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kata Sandi</label>
            <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Daftar</button>
    </form>

    <div class="text-center mt-3 bottom-link">
        Sudah punya akun? <a href="../auth/login.php">Masuk</a>
    </div>
</div>

</body>
</html>