
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$namaPengunjung = isset($_SESSION['nama'])
    ? htmlspecialchars($_SESSION['nama'])
    : 'Pengunjung';

// Menyesuaikan alamat jika halaman berada di folder views
$basePath = (basename(dirname($_SERVER['SCRIPT_NAME'])) == 'views') ? '../' : '';
?>

<header class="header-beranda">

    <button
        type="button"
        class="menu-toggle"
        id="menuToggle"
        aria-label="Buka menu"
        aria-expanded="false"
    >
        ☰
    </button>

    <div class="logo-beranda">
        <img
            src="https://museummusikindonesia.id/wp-content/uploads/2026/05/museummusik-logo1.png"
            alt="Logo Museum Musik Indonesia"
        >
        <h2>Museum Musik Indonesia</h2>
    </div>

    <form
        action="<?= $basePath; ?>koleksi.php"
        method="GET"
        class="pencarian-header"
    >
        <input
            type="search"
            name="cari"
            placeholder="Cari koleksi musik..."
            value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>"
        >

        <button type="submit">Cari</button>
    </form>

    <div class="akun-beranda">
        <span>Halo, <?= $namaPengunjung; ?></span>

        <a href="<?= $basePath; ?>logout.php">
            Keluar
        </a>
    </div>

</header>
