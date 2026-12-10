
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../models/koleksi.php';

$koleksi = new Koleksi();

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if ($keyword != '') {
    $dataKoleksi = $koleksi->cariKoleksi($keyword);
} else {
    $dataKoleksi = $koleksi->tampilSemuaKoleksi();
}

$halamanAktif = 'daftar_koleksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Koleksi - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../beranda.css">
    <link rel="stylesheet" href="../sidebar.css">
    <link rel="stylesheet" href="../daftar_koleksi.css">
</head>
<body>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar.php'; ?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="konten-daftar">

    <section class="judul-daftar">
        <div>
            <h1>Daftar Koleksi</h1>
            <p>Data koleksi Museum Musik Indonesia</p>
        </div>

        <a href="../tambah_koleksi.php" class="tombol-tambah">
            + Tambah Koleksi
        </a>
    </section>

    <section class="panel-daftar">

        <form action="daftar_koleksi.php" method="GET" class="form-cari">
            <input
                type="text"
                name="keyword"
                placeholder="Cari nomor inventaris atau judul koleksi..."
                value="<?= htmlspecialchars($keyword); ?>"
            >

            <button type="submit">Cari</button>
            <a href="daftar_koleksi.php" class="tombol-reset">Reset</a>
        </form>

        <div class="tabel-wrapper">
            <table class="tabel-koleksi">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nomor Inventaris</th>
                        <th>Judul Koleksi</th>
                        <th>Tahun Perolehan</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if ($dataKoleksi && mysqli_num_rows($dataKoleksi) > 0) {
                        while ($row = mysqli_fetch_assoc($dataKoleksi)) {

                            $namaGambar = !empty($row['gambar_koleksi'])
                                ? basename($row['gambar_koleksi'])
                                : 'OIP.jpeg';

                            $lokasiGambar = __DIR__ . '/../images/' . $namaGambar;

                            if (!is_file($lokasiGambar)) {
                                $namaGambar = 'OIP.jpeg';
                            }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <img
                                src="../images/<?= htmlspecialchars($namaGambar); ?>"
                                alt="<?= htmlspecialchars($row['judul_koleksi']); ?>"
                                style="width:65px;height:65px;object-fit:contain;border-radius:8px;background:#f3e4ce;padding:4px;"
                            >
                        </td>

                        <td><?= htmlspecialchars($row['nomor_inventaris']); ?></td>

                        <td><?= htmlspecialchars($row['judul_koleksi']); ?></td>

                        <td><?= htmlspecialchars($row['tahun_perolehan'] ?? '-'); ?></td>

                        <td><?= htmlspecialchars($row['kategori_koleksi']); ?></td>

                        <td class="aksi-tabel">
                            <a
                                href="edit_koleksi.php?id=<?= $row['id_koleksi']; ?>"
                                class="tombol-edit"
                            >Edit</a>

                            <a
                                href="../controllers/HapusKoleksiController.php?id=<?= $row['id_koleksi']; ?>"
                                class="tombol-hapus"
                                onclick="return confirm('Yakin ingin menghapus koleksi ini?');"
                            >Hapus</a>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="7" class="data-kosong">
                            Koleksi tidak ditemukan.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

<?php include '../layout/footer.php'; ?>

</body>
</html>
