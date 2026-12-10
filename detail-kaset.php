
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$daftarKaset = [
    [
        "nama" => "Bintang Kehidupan",
        "penyanyi" => "Nike Ardilla",
        "tahun" => "1990",
        "gambar" => "kaset-bintang-kehidupan.jpg",
        "deskripsi" => "Salah satu album populer Nike Ardilla."
    ],
    [
        "nama" => "Camellia I",
        "penyanyi" => "Ebiet G. Ade",
        "tahun" => "1979",
        "gambar" => "kaset-camellia.jpg",
        "deskripsi" => "Album musik karya Ebiet G. Ade."
    ],
    [
        "nama" => "Jarum Neraka",
        "penyanyi" => "Nicky Astria",
        "tahun" => "1985",
        "gambar" => "kaset-jarum-neraka.jpg",
        "deskripsi" => "Album dari penyanyi rock Indonesia."
    ],
    [
        "nama" => "Sarjana Muda",
        "penyanyi" => "Iwan Fals",
        "tahun" => "1981",
        "gambar" => "kaset-sarjana-muda.jpg",
        "deskripsi" => "Album yang memuat karya musik Iwan Fals."
    ],
    [
        "nama" => "Angan",
        "penyanyi" => "Gigi",
        "tahun" => "1994",
        "gambar" => "kaset-angan.jpg",
        "deskripsi" => "Salah satu album dari grup musik Gigi."
    ],
    [
        "nama" => "The Best KLa Project",
        "penyanyi" => "KLa Project",
        "tahun" => "1993",
        "gambar" => "kaset-kla-project.jpg",
        "deskripsi" => "Kumpulan karya musik KLa Project."
    ],
    [
        "nama" => "Java Jive II",
        "penyanyi" => "Java Jive",
        "tahun" => "1995",
        "gambar" => "kaset-java-jive.jpg",
        "deskripsi" => "Album dari grup musik Java Jive."
    ],
    [
        "nama" => "Tegar",
        "penyanyi" => "Rossa",
        "tahun" => "1999",
        "gambar" => "kaset-tegar.jpg",
        "deskripsi" => "Album musik dari penyanyi Rossa."
    ],
    [
        "nama" => "Citra Pesona",
        "penyanyi" => "Vina Panduwinata",
        "tahun" => "1982",
        "gambar" => "kaset-citra-pesona.jpg",
        "deskripsi" => "Album karya Vina Panduwinata."
    ],
    [
        "nama" => "Tangan-tangan Setan",
        "penyanyi" => "Nicky Astria",
        "tahun" => "1986",
        "gambar" => "kaset-tangan-tangan-setan.jpg",
        "deskripsi" => "Album musik dari Nicky Astria."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Koleksi Kaset Musik - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="detail-kaset.css?v=8">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="halaman-kaset">

            <!-- DETAIL UTAMA -->
            <div class="detail-koleksi-box">

                <div class="detail-image-box">
                    <img src="images/kaset2.jpg" alt="Koleksi Kaset Musik">
                </div>

                <div class="detail-content-box">

                    <p class="sub-judul">DETAIL KOLEKSI</p>

                    <h1>Kaset Musik</h1>

                    <p>
                        Kaset musik merupakan salah satu media penyimpanan
                        dan pemutar rekaman suara yang menggunakan pita
                        magnetik. Media ini pernah populer di kalangan
                        masyarakat untuk menikmati dan mengoleksi musik.
                    </p>

                    <p>
                        Koleksi kaset memperlihatkan berbagai karya penyanyi
                        dan grup musik Indonesia dari beragam periode
                        perkembangan musik. Melalui koleksi ini, pengunjung
                        dapat mengenal kembali rekaman musik yang pernah
                        beredar di masyarakat.
                    </p>

                    <div class="detail-info-grid">

                        <div class="info-row">
                            <span class="label">Jenis Koleksi</span>
                            <span class="nilai">Media Rekaman Audio</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Nilai</span>
                            <span class="nilai">Informasi, Sejarah dan Budaya</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Periode</span>
                            <span class="nilai">Berbagai masa perkembangan musik</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Media</span>
                            <span class="nilai">Pita Magnetik</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMASI KASET -->
            <div class="bagian-definisi-box">

                <div class="info-kaset-grid">

                    <div class="kartu-info-box">
                        <h2>Tentang Kaset Musik</h2>
                        <p>
                            Kaset musik merupakan media penyimpanan rekaman
                            suara yang menggunakan pita magnetik untuk
                            merekam dan memutar musik. Kaset pernah menjadi
                            salah satu media yang banyak digunakan
                            masyarakat untuk menikmati, menyimpan,
                            dan mengoleksi lagu.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Karakteristik Koleksi</h2>
                        <p>
                            Kaset musik memiliki bentuk fisik berupa wadah
                            plastik yang berisi pita magnetik. Setiap kaset
                            umumnya dilengkapi sampul, label album,
                            nama penyanyi, serta informasi lagu.
                            Koleksi ini memuat berbagai genre dan
                            karya musisi Indonesia.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Nilai Sejarah dan Budaya</h2>
                        <p>
                            Kaset musik memiliki nilai sejarah sebagai
                            bagian dari perkembangan industri rekaman
                            dan budaya mendengarkan musik di Indonesia.
                            Keberadaannya membantu mengenalkan karya
                            para musisi serta menggambarkan kebiasaan
                            masyarakat dalam menikmati musik pada masa lalu.
                        </p>
                    </div>

                </div>

            </div>

            <!-- DAFTAR KOLEKSI -->
            <div class="bagian-contoh-box">

                <h2>Contoh Koleksi Kaset Musik</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh album musik yang tersedia
                    dalam bentuk koleksi kaset.
                </p>

                <div class="koleksi-grid-box">

                    <?php foreach ($daftarKaset as $kaset) : ?>

                        <article class="kartu-album-box">

                            <div class="wadah-gambar-album">

                                <img
                                    src="images/<?php echo htmlspecialchars($kaset['gambar']); ?>"
                                    alt="Album <?php echo htmlspecialchars($kaset['nama']); ?>"
                                    class="gambar-album-kaset"
                                    loading="lazy"
                                >

                            </div>

                            <div class="album-info-text">

                                <p class="penyanyi">
                                    <?php echo htmlspecialchars($kaset['penyanyi']); ?>
                                </p>

                                <p class="judul">
                                    <?php echo htmlspecialchars($kaset['nama']); ?>
                                </p>

                                <p class="tahun">
                                    Tahun: <?php echo htmlspecialchars($kaset['tahun']); ?>
                                </p>

                                <p class="deskripsi-kaset">
                                    <?php echo htmlspecialchars($kaset['deskripsi']); ?>
                                </p>

                                <a
                                    class="tombol-cari-lagu"
                                    href="https://www.youtube.com/results?search_query=<?php echo urlencode($kaset['nama'] . ' ' . $kaset['penyanyi'] . ' album'); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Cari Lagu di YouTube
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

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
