<?php
include 'koneksi.php';

$pesan = "";

if (isset($_POST['register'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama!";

    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nama, email, password)
                  VALUES ('$nama', '$email', '$password_hash')";

        if (mysqli_query($conn, $query)) {

            $pesan = "Pendaftaran berhasil! Silakan login.";

        } else {

            $pesan = "Pendaftaran gagal. Email mungkin sudah digunakan.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Museum Musik Indonesia</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>

    <main class="register-container">

        <div class="register-box">

            <h1>Museum Musik Indonesia</h1>

            <p>Buat Akun untuk Mengakses Katalog Digital Museum Musik Indonesia</p>

            <?php if ($pesan != "") { ?>
                <p><?php echo htmlspecialchars($pesan); ?></p>
            <?php } ?>

            <form action="" method="POST">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                    placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Password</label>
                    <input type="password" id="konfirmasi_password"
                    name="konfirmasi_password"
                    placeholder="Ulangi password" required>
                </div>

                <button type="submit" name="register">Daftar</button>

            </form>

            <p class="login-text">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </div>

    </main>

</body>
</html>