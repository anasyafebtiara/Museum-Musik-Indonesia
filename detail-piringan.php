
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/Service/database.php';

// Mengambil data koleksi piringan hitam dari database
$queryPiringan = "
    SELECT
        k.*,
        GROUP_CONCAT(DISTINCT p.nama_pencipta SEPARATOR ', ') AS nama_pencipta
    FROM koleksi_mmi k
    LEFT JOIN koleksi_pencipta kp
        ON k.id_koleksi = kp.id_koleksi
    LEFT JOIN pencipta p
        ON kp.id_pencipta = p.id_pencipta
    WHERE k.kategori_koleksi = 'Piringan Hitam'
    GROUP BY k.id_koleksi
    ORDER BY k.id_koleksi DESC
";

$resultPiringan = mysqli_query($conn, $queryPiringan);

if (!$resultPiringan) {
    die("Gagal mengambil data koleksi: " . mysqli_error($conn));
}

// Gambar cadangan untuk koleksi lama yang belum memiliki gambar upload
function gambarPiringan($koleksi)
{
    // Prioritaskan gambar yang diunggah melalui formulir
    if (!empty($koleksi['gambar_koleksi'])) {

        $namaFile = basename($koleksi['gambar_koleksi']);
        $lokasiFile = __DIR__ . '/images/' . $namaFile;

        if (is_file($lokasiFile)) {
            return 'images/' . $namaFile;
        }
    }

    // Pemetaan gambar untuk koleksi lama
    $petaGambar = [
        'Badai Pasti Berlalu' => 'piringan-badai-pasti-berlalu.jpg',
        'Guruh Gipsy' => 'piringan-guruh-gipsy.jpg',
        'Sabda Alam' => 'piringan-sabda-alam.jpg',
        'Puspa Indah' => 'piringan-puspa-indah.jpg',
        'Cermin' => 'piringan-cermin.jpg',
        'Sarjana Muda' => 'piringan-sarjana-muda.jpg',
        'Camellia' => 'piringan-camellia-1.jpg',
        'Badai di Awal Bahagia' => 'piringan-koes-plus.jpg',
        'Musik Saya Adalah Saya' => 'piringan-gombloh.jpg',
        'LCLR Prambors' => 'piringan-lclr-prambors.jpg'
    ];

    foreach ($petaGambar as $kataJudul => $namaFile) {

        if (stripos($koleksi['judul_koleksi'], $kataJudul) !== false) {

            $lokasiFile = __DIR__ . '/images/' . $namaFile;

            if (is_file($lokasiFile)) {
                return 'images/' . $namaFile;
            }
        }
    }

    // Gambar cadangan terakhir
    return 'images/piringan-hitam.jpg';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Koleksi Piringan Hitam - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="detail-piringan.css?v=7">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="halaman-piringan">

            <!-- DETAIL UTAMA -->
            <div class="detail-koleksi-box">

                <div class="detail-image-box">
                    <img
                        src="images/piringan-hitam.jpg"
                        alt="Koleksi Piringan Hitam"
                    >
                </div>

                <div class="detail-content-box">

                    <p class="sub-judul">DETAIL KOLEKSI</p>

                    <h1>Koleksi Piringan Hitam</h1>

                    <p>
                        Piringan hitam merupakan salah satu media penyimpanan
                        rekaman suara yang berbentuk cakram. Media ini digunakan
                        untuk merekam dan memutar musik melalui alur yang terdapat
                        pada permukaan piringan.
                    </p>

                    <p>
                        Koleksi piringan hitam menyimpan berbagai rekaman musik
                        Indonesia dari beragam penyanyi dan kelompok musik.
                        Keberadaannya menjadi bagian dari dokumentasi perkembangan
                        industri rekaman dan perjalanan musik Indonesia.
                    </p>

                    <div class="detail-info-grid">

                        <div class="info-row">
                            <span class="label">Jenis Koleksi</span>
                            <span class="nilai">Piringan Hitam</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Bentuk Media</span>
                            <span class="nilai">Cakram Rekaman</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Fungsi</span>
                            <span class="nilai">Penyimpanan Rekaman Suara</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Isi Koleksi</span>
                            <span class="nilai">Album Musik Indonesia</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMASI PIRINGAN HITAM -->
            <div class="bagian-definisi-box">

                <div class="info-kaset-grid">

                    <div class="kartu-info-box">

                        <h2>Tentang Piringan Hitam</h2>

                        <p>
                            Piringan hitam merupakan media rekaman suara
                            berbentuk cakram yang dimainkan menggunakan
                            alat pemutar piringan hitam atau turntable.
                        </p>

                    </div>

                    <div class="kartu-info-box">

                        <h2>Karakteristik Koleksi</h2>

                        <p>
                            Piringan hitam memiliki alur spiral pada
                            permukaannya. Setiap album biasanya dilengkapi
                            sampul yang memuat judul album dan identitas musisi.
                        </p>

                    </div>

                    <div class="kartu-info-box">

                        <h2>Nilai Sejarah dan Budaya</h2>

                        <p>
                            Piringan hitam menjadi salah satu media penting
                            dalam mendokumentasikan karya musisi serta
                            perkembangan industri musik Indonesia.
                        </p>

                    </div>

                </div>

            </div>

            <!-- DAFTAR KOLEKSI DARI DATABASE -->
            <div class="bagian-contoh-box">

                <h2>Contoh Koleksi Piringan Hitam</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh album musik yang tersedia
                    dalam format piringan hitam.
                </p>

                <div class="koleksi-grid-box">

                    <?php if (mysqli_num_rows($resultPiringan) > 0): ?>

                        <?php while ($piringan = mysqli_fetch_assoc($resultPiringan)): ?>

                            <?php
                            $gambar = gambarPiringan($piringan);

                            $penyanyi = trim($piringan['nama_pencipta'] ?? '');

                            $tahun = !empty($piringan['tahun_perolehan'])
                                ? $piringan['tahun_perolehan']
                                : '';

                            $judul = $piringan['judul_koleksi'];

                            $kataKunciYoutube = $judul . ' ' . $penyanyi . ' album';
                            ?>

                            <article class="kartu-album-box">

                                <div class="wadah-gambar-album">

                                    <img
                                        src="<?= htmlspecialchars($gambar, ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="<?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?>"
                                        class="gambar-album-piringan"
                                        loading="lazy"
                                    >

                                </div>

                                <div class="album-info-text">

                                    <?php if ($penyanyi !== ''): ?>
                                        <p class="penyanyi">
                                            <?= htmlspecialchars($penyanyi, ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    <?php endif; ?>

                                    <p class="judul">
                                        <?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <?php if ($tahun !== ''): ?>
                                        <p class="tahun">
                                            Tahun:
                                            <?= htmlspecialchars($tahun, ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    <?php endif; ?>

                                    <p class="tahun">
                                        Nomor Inventaris:
                                        <?= htmlspecialchars($piringan['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <?php if (!empty($piringan['deskripsi_koleksi'])): ?>

                                        <p class="deskripsi-album">
                                            <?= nl2br(htmlspecialchars($piringan['deskripsi_koleksi'], ENT_QUOTES, 'UTF-8')); ?>
                                        </p>

                                    <?php endif; ?>

                                    <a
                                        class="tombol-cari-lagu"
                                        href="https://www.youtube.com/results?search_query=<?= urlencode($kataKunciYoutube); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Cari Lagu di YouTube
                                    </a>

                                </div>

                            </article>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="koleksi-kosong">
                            Belum ada koleksi piringan hitam yang ditambahkan.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

            <!-- TOMBOL KEMBALI -->
            <div class="wrapper-kembali">

                <a href="koleksi.php" class="btn-kembali">
                    &larr; Kembali ke Koleksi
                </a>

            </div>

        </main>

    </div>

</div>

<?php include 'layout/footer.php'; ?>

</body>
</html>
