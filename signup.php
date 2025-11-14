<?php
session_start();
// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'config.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);

    // Validasi input
    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = 'Semua field harus diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        try {
            // Cek apakah username sudah ada
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = 'Username sudah digunakan.';
            } else {
                // Hash password dan simpan ke database
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, nama_lengkap) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $nama_lengkap]);

                $success = 'Pendaftaran berhasil. Silakan login.';
            }
        } catch(PDOException $e) {
            $error = 'Terjadi kesalahan saat mendaftar.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 style="text-align: center;">Daftar</h2>
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><?= htmlspecialchars($success); ?></div>
            <p><a href="login.php">Silakan Login</a></p>
        <?php else: ?>
            <form method="POST">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" required>

                <label for="password">Password (min. 6 karakter):</label>
                <input type="password" name="password" id="password" required>

                <label for="nama_lengkap">Nama Lengkap:</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" required>
                <div class="button-container">
                <button type="submit">Daftar</button>
                </div>
            </form>
            <p>Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        <?php endif; ?>
        <div class="footer">&copy; 2025 Caesar Raja Yusri</div>
    </div>
</body>
</html>