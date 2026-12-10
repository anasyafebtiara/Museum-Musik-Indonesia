
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../models/koleksi.php';

$koleksi = new Koleksi();

if (!isset($_GET['id'])) {
    die("ID koleksi tidak ditemukan.");
}

$id = (int) $_GET['id'];
$data = $koleksi->tampilKoleksiById($id);

if (!$data) {
    die("Data koleksi tidak ditemukan.");
}

$halamanAktif = 'daftar_koleksi.php';

// Mengambil gambar yang sudah tersimpan
$gambarSaatIni = !empty($data['gambar_koleksi'])
    ? basename($data['gambar_koleksi'])
    : 'OIP.jpeg';

$lokasiGambar = __DIR__ . '/../images/' . $gambarSaatIni;

if (!is_file($lokasiGambar)) {
    $gambarSaatIni = 'OIP.jpeg';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Koleksi - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../beranda.css">
    <link rel="stylesheet" href="../sidebar.css">
    <link rel="stylesheet" href="../edit-koleksi.css?v=12">
</head>

<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="konten-edit">

    <div class="judul-edit">
        <h1>Edit Koleksi</h1>
        <p>Perbarui informasi koleksi Museum Musik Indonesia.</p>
    </div>

    <section class="form-edit">

        <div class="form-edit-header">
            <h2>Formulir Edit Koleksi</h2>
            <p>Silakan ubah informasi koleksi sesuai data yang benar.</p>
        </div>

        <form
            action="../controllers/EditKoleksiController.php"
            method="POST"
            enctype="multipart/form-data"
        >

            <input
                type="hidden"
                name="id_koleksi"
                value="<?= htmlspecialchars($data['id_koleksi']); ?>"
            >

            <div class="grup-form">
                <label for="nomor_inventaris">Nomor Inventaris</label>
                <input
                    type="text"
                    id="nomor_inventaris"
                    name="nomor_inventaris"
                    value="<?= htmlspecialchars($data['nomor_inventaris']); ?>"
                    required
                >
            </div>

            <div class="grup-form">
                <label for="judul_koleksi">Judul Koleksi</label>
                <input
                    type="text"
                    id="judul_koleksi"
                    name="judul_koleksi"
                    value="<?= htmlspecialchars($data['judul_koleksi']); ?>"
                    required
                >
            </div>

            <div class="grup-form">
                <label for="tahun_perolehan">Tahun Perolehan</label>
                <input
                    type="number"
                    id="tahun_perolehan"
                    name="tahun_perolehan"
                    value="<?= htmlspecialchars($data['tahun_perolehan'] ?? ''); ?>"
                    min="1000"
                    max="2100"
                >
            </div>

            <div class="grup-form">
                <label for="kategori_koleksi">Kategori Koleksi</label>

                <select
                    name="kategori_koleksi"
                    id="kategori_koleksi"
                    required
                >
                    <?php
                    $kategoriPilihan = [
                        'Piringan Hitam',
                        'Kaset',
                        'Instrumen Musik',
                        'Majalah Musik',
                        'CD Musik'
                    ];

                    foreach ($kategoriPilihan as $kategori) :
                    ?>
                        <option
                            value="<?= htmlspecialchars($kategori); ?>"
                            <?= $data['kategori_koleksi'] == $kategori ? 'selected' : ''; ?>
                        >
                            <?= htmlspecialchars($kategori); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- GAMBAR KOLEKSI -->
            <div class="grup-form grup-gambar">

                <label>Gambar Koleksi Saat Ini</label>

                <div class="preview-gambar-edit">
                    <img
                        src="../images/<?= htmlspecialchars($gambarSaatIni); ?>"
                        alt="Gambar <?= htmlspecialchars($data['judul_koleksi']); ?>"
                        style="width: 180px; height: 180px; object-fit: contain; border-radius: 10px; background: #f3e4ce; padding: 8px;"
                    >
                </div>

                <label for="gambar_koleksi">Ganti Gambar Koleksi</label>

                <input
                    type="file"
                    id="gambar_koleksi"
                    name="gambar_koleksi"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    Format JPG, PNG, atau WEBP. Maksimal 5 MB.
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

            </div>

            <div class="aksi-edit">

                <button type="submit" name="simpan" class="tombol-simpan">
                    Simpan Perubahan
                </button>

                <a href="daftar_koleksi.php" class="tombol-kembali">
                    Kembali
                </a>

            </div>

        </form>

    </section>

</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>

</body>
</html>
