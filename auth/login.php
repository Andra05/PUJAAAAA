
<?php
session_start();

?>
<?php
include '../auth/db_connect.php'; // Pastikan file ini konek ke database MySQL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi input
    if (empty($email) || empty($password)) {
        $error = "Email dan kata sandi tidak boleh kosong!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Ambil user berdasarkan email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: ../index.php");
            exit;
        } else {
            $error = "Email atau kata sandi salah!";
        }
    }

    // Menampilkan pesan kesalahan jika ada
    if (isset($error)) {
        echo "<div class='error'>$error</div>";
    }

    // Menutup statement dan koneksi
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Rekominasi</title>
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

        .forgot-link {
            font-size: 0.85rem;
            color: #696cff;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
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
    <!-- Logo -->
    <div class="text-center mb-4">
        <img src="../assets/img/LOGO.png" alt="Logo" style="height: 50px;">
    </div>

    <!-- Welcome Text -->
    <div class="text-start mb-4">
        <h4>Selamat datang! 👋</h4>
        <p>Silahkan masuk ke akun kamu</p>
    </div>

    <!-- Error message -->
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <!-- Login form -->
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
            <label class="form-label d-flex justify-content-between">
                Password
                <a href="#" class="forgot-link">Forgot Password?</a>
            </label>
            <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Remember Me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign in</button>
    </form>

    <div class="text-center mt-3 bottom-link">
        New on our platform? <a href="../auth/register.php">Create an account</a>
    </div>
</div>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    // Lakukan fetch ke server untuk memeriksa session login
    fetch('check_login.php')
      .then(res => res.text())
      .then(data => {
        console.log('Status login:', data); // Debug (boleh hapus nanti)
        if (data.trim() === 'true') {
          // Jika sudah login, arahkan langsung ke halaman rekomendasi
          window.location.href = '/rekomendasi/index.php';
        }
      })
      .catch(err => {
        console.error('Gagal memeriksa login:', err);
      });
  });
</script>

</body>
</html>
