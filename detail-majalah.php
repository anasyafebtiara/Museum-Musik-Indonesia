
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$daftarMajalah = [
    [
        "nama" => "Musika",
        "tahun" => "1958",
        "gambar" => "majalah-musika-1958.jpg",
        "deskripsi" => "Contoh koleksi majalah Musika."
    ],
    [
        "nama" => "Diskorina",
        "tahun" => "1961",
        "gambar" => "majalah-diskorina-1961.jpg",
        "deskripsi" => "Contoh koleksi majalah Diskorina."
    ],
    [
        "nama" => "Aktuil",
        "tahun" => "1967–1978",
        "gambar" => "majalah-aktuil-1971.jpg",
        "deskripsi" => "Contoh edisi majalah Aktuil."
    ],
    [
        "nama" => "Favorita",
        "tahun" => "1967–1978",
        "gambar" => "majalah-favorita.jpg",
        "deskripsi" => "Contoh koleksi majalah Favorita."
    ],
    [
        "nama" => "Paradiso",
        "tahun" => "1967–1978",
        "gambar" => "majalah-paradiso.jpg",
        "deskripsi" => "Contoh koleksi majalah Paradiso."
    ],
    [
        "nama" => "Junior",
        "tahun" => "1973",
        "gambar" => "majalah-junior-1973.jpg",
        "deskripsi" => "Contoh koleksi majalah Junior."
    ],
    [
        "nama" => "Star",
        "tahun" => "1967–1978",
        "gambar" => "majalah-star.jpg",
        "deskripsi" => "Contoh koleksi majalah Star."
    ],
    [
        "nama" => "Top",
        "tahun" => "1974",
        "gambar" => "majalah-top-1974.jpg",
        "deskripsi" => "Contoh koleksi majalah Top."
    ],
    [
        "nama" => "Varianada",
        "tahun" => "1971",
        "gambar" => "majalah-varianada-1971.jpg",
        "deskripsi" => "Contoh edisi majalah Varianada."
    ],
    [
        "nama" => "Vista",
        "tahun" => "1983",
        "gambar" => "majalah-vista-1983.jpg",
        "deskripsi" => "Contoh koleksi majalah Vista."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Koleksi Majalah Musik - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="detail-majalah.css?v=2">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="halaman-majalah">

            <!-- DETAIL UTAMA -->
            <div class="detail-koleksi-box">

                <div class="detail-image-box">
                    <img src="images/majalah.jpg" alt="Koleksi Majalah Musik">
                </div>

                <div class="detail-content-box">

                    <p class="sub-judul">DETAIL KOLEKSI</p>

                    <h1>Majalah Musik</h1>

                    <p>
                        Majalah musik merupakan media cetak yang memuat berbagai informasi mengenai dunia musik, seperti berita musisi, ulasan album, wawancara, dan perkembangan industri musik.
                    </p>

                    <p>
                        Majalah musik menjadi salah satu sumber dokumentasi perkembangan musik dari masa ke masa. Melalui koleksi ini, pengunjung dapat mengenal informasi dan budaya musik yang pernah berkembang di masyarakat.
                    </p>

                    <div class="detail-info-grid">

                        <div class="info-row">
                            <span class="label">Jenis Koleksi</span>
                            <span class="nilai">Media Cetak</span>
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
                            <span class="nilai">Majalah Cetak</span>
                        </div>

                    </div>
                </div>

            </div>

            <!-- INFORMASI MAJALAH -->
            <div class="bagian-definisi-box">

                <div class="info-kaset-grid">

                    <div class="kartu-info-box">
                        <h2>Tentang Majalah Musik</h2>
                        <p>
                            Majalah musik adalah media publikasi berkala yang membahas berbagai hal mengenai musik. Isinya dapat berupa artikel, berita, wawancara, ulasan karya, dan informasi tentang musisi.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Karakteristik Koleksi</h2>
                        <p>
                            Majalah musik memiliki ciri berupa halaman cetak yang berisi teks, foto, ilustrasi, dan informasi. Setiap edisi dapat memiliki tema dan pembahasan yang berbeda.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Nilai Sejarah dan Budaya</h2>
                        <p>
                            Majalah musik dapat menjadi sumber informasi untuk mempelajari perkembangan musisi, tren musik, industri rekaman, serta budaya populer pada periode tertentu.
                        </p>
                    </div>

                </div>

            </div>

            <!-- DAFTAR KOLEKSI -->
            <div class="bagian-contoh-box">

                <h2>Contoh Koleksi Majalah Musik</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh majalah musik dari berbagai periode.
                </p>

                <div class="koleksi-grid-box">

                    <?php foreach ($daftarMajalah as $majalah) : ?>

                        <div class="kartu-album-box">

                            <div class="wadah-gambar-album">

                                <img
                                    src="images/<?php echo htmlspecialchars($majalah['gambar']); ?>"
                                    alt="Majalah <?php echo htmlspecialchars($majalah['nama']); ?>"
                                    class="gambar-album-majalah"
                                >

                            </div>

                            <div class="album-info-text">

                                <p class="penyanyi">Majalah Musik</p>

                                <p class="judul">
                                    <?php echo htmlspecialchars($majalah['nama']); ?>
                                </p>

                                <p class="tahun">
                                    Tahun: <?php echo htmlspecialchars($majalah['tahun']); ?>
                                </p>

                                <p class="deskripsi-majalah">
                                    <?php echo htmlspecialchars($majalah['deskripsi']); ?>
                                </p>

                            </div>

                        </div>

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
