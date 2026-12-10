
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once 'Service/database.php';

$halamanAktif = 'tambah_koleksi.php';

// Mengambil koleksi terbaru beserta nama penciptanya
$query = "
    SELECT
        k.*,
        GROUP_CONCAT(DISTINCT p.nama_pencipta SEPARATOR ', ') AS nama_pencipta
    FROM koleksi_mmi k
    LEFT JOIN koleksi_pencipta kp
        ON k.id_koleksi = kp.id_koleksi
    LEFT JOIN pencipta p
        ON kp.id_pencipta = p.id_pencipta
    GROUP BY k.id_koleksi
    ORDER BY k.id_koleksi DESC
    LIMIT 12
";

$hasil = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Koleksi - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="tambah_koleksi.css">
</head>
<body>

<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="konten-tambah">

    <section class="judul-tambah">
        <div class="ikon-musik">♫</div>
        <div>
            <h1>Tambah Data Koleksi</h1>
            <p>Masukkan informasi koleksi Museum Musik Indonesia</p>
        </div>
    </section>

    <!-- FORM TAMBAH KOLEKSI -->
    <section class="form-tambah">

        <div class="judul-form">
            <h2>Formulir Koleksi</h2>
            <p>Lengkapi informasi koleksi yang akan ditambahkan.</p>
        </div>

        <form
            action="controllers/KoleksiController.php"
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="grup-form">
                <label for="nomor_inventaris">Nomor Inventaris</label>
                <input
                    type="text"
                    id="nomor_inventaris"
                    name="nomor_inventaris"
                    placeholder="Contoh: MMI-053"
                    required
                >
            </div>

            <div class="grup-form">
                <label for="judul_koleksi">Judul Koleksi</label>
                <input
                    type="text"
                    id="judul_koleksi"
                    name="judul_koleksi"
                    placeholder="Masukkan judul koleksi"
                    required
                >
            </div>

            <div class="grup-form">
                <label for="kategori_koleksi">Kategori Koleksi</label>
                <select
                    id="kategori_koleksi"
                    name="kategori_koleksi"
                    required
                >
                    <option value="">Pilih kategori koleksi</option>
                    <option value="Piringan Hitam">Piringan Hitam</option>
                    <option value="Kaset">Kaset</option>
                    <option value="Instrumen Musik">Instrumen Musik</option>
                    <option value="Majalah Musik">Majalah Musik</option>
                    <option value="CD Musik">CD Musik</option>
                </select>
            </div>

            <div class="grup-form">
                <label for="nama_pencipta">Nama Pencipta / Penyanyi</label>
                <input
                    type="text"
                    id="nama_pencipta"
                    name="nama_pencipta"
                    placeholder="Contoh: Chrisye"
                >
            </div>

            <div class="grup-form">
                <label for="tahun_perolehan">Tahun Perolehan</label>
                <input
                    type="number"
                    id="tahun_perolehan"
                    name="tahun_perolehan"
                    placeholder="Contoh: 1990"
                    min="1000"
                    max="2100"
                >
            </div>

            <div class="grup-form grup-gambar">
                <label for="gambar_koleksi">Gambar Koleksi</label>
                <input
                    type="file"
                    id="gambar_koleksi"
                    name="gambar_koleksi"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small>Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
            </div>

            <div class="grup-form grup-deskripsi">
                <label for="deskripsi_koleksi">Deskripsi Koleksi</label>
                <textarea
                    id="deskripsi_koleksi"
                    name="deskripsi_koleksi"
                    rows="4"
                    placeholder="Tuliskan keterangan singkat mengenai koleksi..."
                ></textarea>
            </div>

            <div class="aksi-form">
                <button type="submit" name="simpan" class="tombol-simpan">
                    Simpan Koleksi
                </button>

                <button type="reset" class="tombol-reset">
                    Reset
                </button>
            </div>

        </form>
    </section>

    <!-- DAFTAR KOLEKSI TERBARU -->
    <section class="bagian-hasil">

        <div class="judul-hasil">
            <h2>Data Koleksi Museum</h2>
            <p>Koleksi terbaru yang sudah tersimpan di database.</p>
        </div>

        <?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>

            <div class="daftar-hasil">

                <?php while ($data = mysqli_fetch_assoc($hasil)): ?>

                    <?php
                    $gambar = !empty($data['gambar_koleksi'])
                        ? 'images/' . $data['gambar_koleksi']
                        : 'images/OIP.jpeg';
                    ?>

                    <article class="kartu-hasil">

                        <div class="gambar-hasil">
                            <img
                                src="<?= htmlspecialchars($gambar); ?>"
                                alt="<?= htmlspecialchars($data['judul_koleksi']); ?>"
                                onerror="this.src='images/OIP.jpeg'"
                            >
                        </div>

                        <div class="isi-hasil">

                            <span class="kategori-hasil">
                                <?= htmlspecialchars($data['kategori_koleksi']); ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($data['judul_koleksi']); ?>
                            </h3>

                            <p>
                                Nomor Inventaris:
                                <strong>
                                    <?= htmlspecialchars($data['nomor_inventaris']); ?>
                                </strong>
                            </p>

                            <p>
                                Pencipta / Penyanyi:
                                <strong>
                                    <?= htmlspecialchars($data['nama_pencipta'] ?? 'Belum diisi'); ?>
                                </strong>
                            </p>

                            <p>
                                Tahun Perolehan:
                                <strong>
                                    <?= !empty($data['tahun_perolehan'])
                                        ? htmlspecialchars($data['tahun_perolehan'])
                                        : 'Belum diketahui'; ?>
                                </strong>
                            </p>

                            <?php if (!empty($data['deskripsi_koleksi'])): ?>
                                <p class="deskripsi-hasil">
                                    <?= nl2br(htmlspecialchars($data['deskripsi_koleksi'])); ?>
                                </p>
                            <?php endif; ?>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="hasil-kosong">
                <div class="ikon-kosong">♫</div>
                <h3>Belum ada data koleksi</h3>
                <p>Data koleksi yang ditambahkan akan muncul di bagian ini.</p>
            </div>

        <?php endif; ?>

    </section>

</main>

<?php include 'layout/footer.php'; ?>

</body>
</html>
