
<?php
// Memulai session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Mengambil data akun berdasarkan email
    $query = mysqli_prepare(
        $conn,
        "SELECT id, nama, email, password, role
         FROM users
         WHERE email = ?"
    );

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    mysqli_stmt_bind_result(
        $query,
        $id,
        $nama,
        $email_db,
        $password_hash,
        $role
    );

    if (mysqli_stmt_fetch($query)) {

        // Memeriksa password
        if (password_verify($password, $password_hash)) {

            // Memperbarui session ID
            session_regenerate_id(true);

            // Menyimpan data akun ke session
            $_SESSION['id'] = $id;
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email_db;
            $_SESSION['role'] = $role;

            mysqli_stmt_close($query);

            // Masuk ke halaman beranda
            header("Location: beranda.php");
            exit;

        } else {
            $pesan = "Password yang kamu masukkan salah!";
        }

    } else {
        $pesan = "Email belum terdaftar!";
    }

    mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

    <main class="login-container">

        <div class="login-box">

            <h1>Museum Musik Indonesia</h1>

            <p>
                Selamat Datang di Katalog Digital Museum Musik Indonesia
            </p>

            <?php if ($pesan != "") { ?>

                <p class="pesan-login">
                    <?php echo htmlspecialchars($pesan); ?>
                </p>

            <?php } ?>

            <form action="" method="POST">

                <div class="form-group">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>

                <button type="submit" name="login">
                    Login
                </button>

            </form>

            <p class="register-text">

                Belum punya akun?

                <a href="register.php">
                    Daftar di sini
                </a>

            </p>

        </div>

    </main>

</body>
</html>
