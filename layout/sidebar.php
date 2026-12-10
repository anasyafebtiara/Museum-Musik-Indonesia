
<?php
$halamanAktif = basename($_SERVER['PHP_SELF']);

$basePath = (basename(dirname($_SERVER['SCRIPT_NAME'])) == 'views') ? '../' : '';

// Mengambil role akun yang sedang login
$role = $_SESSION['role'] ?? 'pengguna';
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-heading">
        <h3>MENU UTAMA</h3>

        <button
            type="button"
            class="sidebar-close"
            id="sidebarClose"
            aria-label="Tutup menu"
        >
            &times;
        </button>
    </div>

    <nav class="menu-sidebar">

        <a
            href="<?= $basePath; ?>beranda.php"
            class="<?= $halamanAktif == 'beranda.php' ? 'active' : ''; ?>"
        >
            <span>⌂</span>
            Beranda
        </a>

        <a
            href="<?= $basePath; ?>tentang.php"
            class="<?= $halamanAktif == 'tentang.php' ? 'active' : ''; ?>"
        >
            <span>ℹ</span>
            Tentang MMI
        </a>

        <a
            href="<?= $basePath; ?>koleksi.php"
            class="<?= $halamanAktif == 'koleksi.php' ? 'active' : ''; ?>"
        >
            <span>♫</span>
            Koleksi
        </a>

        <?php if ($role === 'admin') { ?>

            <a
                href="<?= $basePath; ?>views/daftar_koleksi.php"
                class="<?= $halamanAktif == 'daftar_koleksi.php' ? 'active' : ''; ?>"
            >
                <span>☷</span>
                Daftar Koleksi
            </a>

            <a
                href="<?= $basePath; ?>tambah_koleksi.php"
                class="<?= $halamanAktif == 'tambah_koleksi.php' ? 'active' : ''; ?>"
            >
                <span>＋</span>
                Tambah Koleksi
            </a>

        <?php } ?>

        <a href="<?= $basePath; ?>logout.php">
            <span>↪</span>
            Keluar
        </a>

    </nav>

</aside>
