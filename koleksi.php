
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Menghubungkan database
require_once __DIR__ . '/Service/database.php';

// Mengambil kata kunci pencarian
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$hasilPencarian = null;

// Fungsi untuk mencocokkan gambar asli koleksi
function gambarKoleksi($judul, $kategori) {

    $petaGambar = [

        'Piringan Hitam' => [
            'Badai Pasti Berlalu' => 'piringan-badai-pasti-berlalu.jpg',
            'Camellia' => 'piringan-camellia-1.jpg',
            'Cermin' => 'piringan-cermin.jpg',
            'Gombloh' => 'piringan-gombloh.jpg',
            'Guruh Gipsy' => 'piringan-guruh-gipsy.jpg',
            'Koes Plus' => 'piringan-koes-plus.jpg',
            'LCLR' => 'piringan-lclr-prambors.jpg',
            'Puspa Indah' => 'piringan-puspa-indah.jpg',
            'Sabda Alam' => 'piringan-sabda-alam.jpg',
            'Sarjana Muda' => 'piringan-sarjana-muda.jpg'
        ],

        'Kaset' => [
            'Bintang Kehidupan' => 'kaset-bintang-kehidupan.jpg',
            'Camellia' => 'kaset-camellia.jpg',
            'Citra Pesona' => 'kaset-citra-pesona.jpg',
            'Jarum Neraka' => 'kaset-jarum-neraka.jpg',
            'Java Jive' => 'kaset-java-jive.jpg',
            'KLa Project' => 'kaset-kla-project.jpg',
            'Sarjana Muda' => 'kaset-sarjana-muda.jpg',
            'Tangan-tangan Setan' => 'kaset-tangan-tangan-setan.jpg',
            'Tegar' => 'kaset-tegar.jpg',
            'Angan' => 'kaset-angan.jpg'
        ],

        'CD Musik' => [
            'Chrisye' => 'cd-chrisye.jpg',
            'Dewa 19' => 'cd-dewa19.jpg',
            'Gigi' => 'cd-gigi.jpg',
            'Iwan Fals' => 'cd-iwan-fals.jpg',
            'Nike Ardilla' => 'cd-nike-ardilla.jpg',
            'Lain Dunia' => 'cd-padi-lain-dunia.jpg',
            'Sesuatu Tertunda' => 'cd-padi-sesuatu-tertunda.jpg',
            'Peterpan' => 'cd-peterpan.jpg',
            'Sheila' => 'cd-sheila-on-7.jpg'
        ],

        'Instrumen Musik' => [
            'Angklung' => 'instrumen-angklung.jpg',
            'Bass' => 'instrumen-bass.jpg',
            'Drum' => 'instrumen-drum-set.jpg',
            'Gamelan' => 'instrumen-gamelan.jpg',
            'Gitar Listrik' => 'instrumen-gitar-listrik.jpg',
            'Kecapi' => 'instrumen-kecapi.jpg',
            'Kendang' => 'instrumen-kendang.jpg',
            'Keyboard' => 'instrumen-keyboard.jpg',
            'Piano' => 'instrumen-piano.jpg',
            'Sasando' => 'instrumen-sasando.jpg'
        ],

        'Majalah Musik' => [
            'Aktuil' => 'majalah-aktuil-1971.jpg',
            'Diskorina' => 'majalah-diskorina-1961.jpg',
            'Favorita' => 'majalah-favorita.jpg',
            'Junior' => 'majalah-junior-1973.jpg',
            'Musika' => 'majalah-musika-1958.jpg',
            'Paradiso' => 'majalah-paradiso.jpg',
            'Star' => 'majalah-star.jpg',
            'Top' => 'majalah-top-1974.jpg',
            'Varianada' => 'majalah-varianada-1971.jpg',
            'Vista' => 'majalah-vista-1983.jpg'
        ]
    ];

    if (isset($petaGambar[$kategori])) {

        foreach ($petaGambar[$kategori] as $kataJudul => $namaFile) {

            if (stripos($judul, $kataJudul) !== false) {

                $lokasiFile = __DIR__ . '/images/' . $namaFile;

                if (file_exists($lokasiFile)) {
                    return 'images/' . $namaFile;
                }
            }
        }
    }

    // Gambar cadangan jika belum ada pasangan foto
    return 'images/hero-museum.jpg';
}


// Proses pencarian koleksi
if ($cari !== '') {

    $keyword = "%" . $cari . "%";

    $queryCari = "SELECT * FROM koleksi_mmi
                  WHERE nomor_inventaris LIKE ?
                  OR judul_koleksi LIKE ?
                  OR kategori_koleksi LIKE ?
                  ORDER BY id_koleksi ASC";

    $stmt = mysqli_prepare($conn, $queryCari);

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $keyword,
        $keyword,
        $keyword
    );

    mysqli_stmt_execute($stmt);

    $hasilPencarian = mysqli_stmt_get_result($stmt);
}


// Daftar kategori koleksi
$daftarKoleksi = [
    [
        'nama' => 'Piringan Hitam',
        'deskripsi' => 'Koleksi rekaman musik dalam bentuk piringan hitam yang menyimpan berbagai karya musik dari masa ke masa.',
        'gambar' => 'images/piringan-hitam.jpg',
        'link' => 'detail-piringan.php'
    ],
    [
        'nama' => 'Kaset',
        'deskripsi' => 'Koleksi rekaman musik berbentuk kaset yang pernah populer dan menjadi bagian dari perkembangan musik.',
        'gambar' => 'images/kaset2.jpg',
        'link' => 'detail-kaset.php'
    ],
    [
        'nama' => 'Instrumen Musik',
        'deskripsi' => 'Koleksi alat musik yang digunakan untuk menghasilkan berbagai bunyi dan karya musik.',
        'gambar' => 'images/instrumen.jpg',
        'link' => 'detail-instrumen.php'
    ],
    [
        'nama' => 'Majalah Musik',
        'deskripsi' => 'Koleksi majalah yang memuat informasi, berita, dan perkembangan dunia musik.',
        'gambar' => 'images/majalah.jpg',
        'link' => 'detail-majalah.php'
    ],
    [
        'nama' => 'CD Musik',
        'deskripsi' => 'Koleksi rekaman musik dalam bentuk compact disc atau CD yang menyimpan berbagai album musik.',
        'gambar' => 'images/cd-musik.jpg',
        'link' => 'detail-cd.php'
    ]
];


// Link menuju halaman detail kategori
$linkKategori = [
    'Piringan Hitam' => 'detail-piringan.php',
    'Kaset' => 'detail-kaset.php',
    'Instrumen Musik' => 'detail-instrumen.php',
    'Majalah Musik' => 'detail-majalah.php',
    'CD Musik' => 'detail-cd.php'
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Koleksi - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="koleksi.css?v=5">
</head>

<body>

<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="konten-utama">

    <section class="judul-halaman">

        <h1>Koleksi Museum Musik Indonesia</h1>

        <p>
            Jelajahi berbagai koleksi yang terdapat di Museum Musik Indonesia,
            mulai dari piringan hitam hingga rekaman musik dalam bentuk CD.
        </p>

    </section>


    <section class="bagian-koleksi">

        <!-- FORM PENCARIAN -->
        <form action="koleksi.php" method="GET" class="form-pencarian">

            <input
                type="text"
                name="cari"
                placeholder="Cari nomor inventaris, judul, atau kategori koleksi..."
                value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <button type="submit">Cari</button>

            <?php if ($cari !== ''): ?>

                <a href="koleksi.php" class="tombol-reset">
                    Reset
                </a>

            <?php endif; ?>

        </form>


        <?php if ($cari !== ''): ?>

            <!-- HASIL PENCARIAN -->
            <section class="hasil-pencarian">

                <h2>Hasil Pencarian</h2>

                <p>
                    Kata kunci:
                    <strong>
                        <?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>
                    </strong>
                </p>


                <?php if ($hasilPencarian && mysqli_num_rows($hasilPencarian) > 0): ?>

                    <div class="hasil-pencarian-container">

                        <?php while ($row = mysqli_fetch_assoc($hasilPencarian)): ?>

                            <?php
                            $kategori = $row['kategori_koleksi'];

                            $gambar = gambarKoleksi(
                                $row['judul_koleksi'],
                                $kategori
                            );

                            $linkDetail = isset($linkKategori[$kategori])
                                ? $linkKategori[$kategori]
                                : 'koleksi.php';
                            ?>

                            <article class="hasil-koleksi-card">

                                <img
                                    src="<?= htmlspecialchars($gambar, ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?= htmlspecialchars($row['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?>"
                                >

                                <div class="hasil-koleksi-info">

                                    <span class="hasil-kategori">
                                        <?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($row['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>

                                    <p>
                                        Nomor Inventaris:
                                        <?= htmlspecialchars($row['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <p>
                                        Tahun Perolehan:
                                        <?= htmlspecialchars($row['tahun_perolehan'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <a href="<?= htmlspecialchars($linkDetail, ENT_QUOTES, 'UTF-8'); ?>">
                                        Lihat Koleksi →
                                    </a>

                                </div>

                            </article>

                        <?php endwhile; ?>

                    </div>

                <?php else: ?>

                    <div class="pesan-kosong">

                        <h3>Koleksi Tidak Ditemukan</h3>

                        <p>
                            Coba gunakan nomor inventaris, judul,
                            atau kata kunci lainnya.
                        </p>

                    </div>

                <?php endif; ?>

            </section>


        <?php else: ?>

            <!-- KARTU KATEGORI -->
            <div class="daftar-koleksi">

                <?php foreach ($daftarKoleksi as $koleksi): ?>

                    <article class="kartu-koleksi">

                        <img
                            src="<?= htmlspecialchars($koleksi['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?= htmlspecialchars($koleksi['nama'], ENT_QUOTES, 'UTF-8'); ?>"
                        >

                        <div class="isi-kartu">

                            <h2>
                                <?= htmlspecialchars($koleksi['nama'], ENT_QUOTES, 'UTF-8'); ?>
                            </h2>

                            <p>
                                <?= htmlspecialchars($koleksi['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <a href="<?= htmlspecialchars($koleksi['link'], ENT_QUOTES, 'UTF-8'); ?>">
                                Lihat Koleksi
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php include 'layout/footer.php'; ?>

</body>
</html>
