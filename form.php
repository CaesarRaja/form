<?php
session_start();
// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config.php';

// Inisialisasi variabel untuk hasil
$hasil = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_nama = trim($_POST['nama']);

    if (!empty($input_nama)) {
        try {
            $stmt = $pdo->prepare("SELECT nama, jurusan, nilai FROM mahasiswa WHERE nama = ?");
            $stmt->execute([$input_nama]);
            $hasil = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($hasil) {
                // Tentukan status dan kelas CSS untuk styling berdasarkan nilai
                $nilai = $hasil['nilai'];
                if ($nilai >= 85) {
                    $status = 'LULUS';
                    $pesan = "Selamat " . htmlspecialchars($hasil['nama']) . ", kamu $status.";
                    $status_class = 'status-lulus';
                } else {
                    $status = 'TIDAK LULUS';
                    $pesan = "Mohon maaf " . htmlspecialchars($hasil['nama']) . ", kamu $status.";
                    $status_class = 'status-tidak-lulus';
                }
                $hasil['status'] = $status;
                $hasil['pesan'] = $pesan;
                $hasil['status_class'] = $status_class;
            } else {
                $error = 'Nama tidak terdaftar';
            }
        } catch(PDOException $e) {
            $error = 'Terjadi kesalahan saat mencari data.';
        }
    } else {
        $error = 'Nama tidak boleh kosong.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Kelulusan Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h2 style="text-align: center;">Cek Kelulusan Mahasiswa</h2>
        </div>

        <!-- Form Input Nama dan Tombol Cek Kelulusan + Logout -->
        <form method="POST">
            <label for="nama">Nama Mahasiswa:</label>
            <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($_POST['nama'] ?? ''); ?>" required>

            <!-- Bungkus tombol dalam div untuk posisi horizontal -->
            <div class="button-group">
                <button type="submit" class="btn-check">Cek Kelulusan</button>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </form>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($hasil && !$error): ?>
            <h3>Profil dan Nilai Mahasiswa</h3>
            <table class="result-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($hasil['nama']); ?></td>
                        <td><?= htmlspecialchars($hasil['jurusan']); ?></td>
                        <td><?= htmlspecialchars($hasil['nilai']); ?></td>
                        <td class="<?= $hasil['status_class']; ?>"><?= htmlspecialchars($hasil['status']); ?></td>
                    </tr>
                </tbody>
            </table>
            <!-- Menampilkan pesan berdasarkan status -->
            <p class="<?= $hasil['status_class']; ?>"><?= $hasil['pesan']; ?></p>
        <?php endif; ?>

        <!-- Footer -->
        <div class="footer">&copy; 2025 Caesar Raja Yusri</div>
    </div>
</body>
</html>