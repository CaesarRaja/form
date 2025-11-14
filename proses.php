<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_nama = trim($_POST['nama']);

    if (!empty($input_nama)) {
        try {
            $stmt = $pdo->prepare("SELECT nama, jurusan, nilai FROM mahasiswa WHERE nama = ?");
            $stmt->execute([$input_nama]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $nama = $result['nama'];
                $jurusan = $result['jurusan'];
                $nilai = $result['nilai'];

                //Logika kelulusan
                $status = $nilai >= 85 ? 'LULUS' : 'TIDAK LULUS';
                $status_class = $nilai >= 85 ? 'status-lulus' : 'status-tidak-lulus';

                echo "<h2>Profil dan Nilai Mahasiswa</h2>";
                echo "<table class='result-table'>";
                echo "<tr><th>Nama</th><th>Jurusan</th><th>Nilai</th><th>Status</th></tr>";
                echo "<tr><td>$nama</td><td>$jurusan</td><td>$nilai</td><td class='$status_class'>$status</td></tr>";
                echo "</table>";
                echo "<p>Selamat $nama, kamu <strong class='$status_class'>$status</strong>.</p>";

            } else {
                echo "<div class='message error'>Nama tidak terdaftar</div>";
            }
        } catch(PDOException $e) {
            die("Query gagal: " . $e->getMessage());
        }
    } else {
        echo "<p>Nama tidak boleh kosong.</p>";
    }
} else {
    header('Location: form.php');
    exit();
}
?>
<p><a href="form.php">Cek Mahasiswa Lain</a> | <a href="dashboard.php">Kembali ke Dashboard</a></p>