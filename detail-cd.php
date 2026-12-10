
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$daftarCD = [
    [
        "judul" => "Bintang Lima",
        "penyanyi" => "Dewa 19",
        "tahun" => "2000",
        "gambar" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-3OXPf3OncCf04g2AWAzyRUTha2FpbO-PvazyXUE2pg&s=10"
    ],
    [
        "judul" => "Sheila on 7",
        "penyanyi" => "Sheila on 7",
        "tahun" => "1999",
        "gambar" => "https://is1-ssl.mzstatic.com/image/thumb/Music211/v4/ac/2a/94/ac2a9423-3cde-923e-27a0-a888feaef94a/8447536313501.jpg/1200x630bb.jpg"
    ],
    [
        "judul" => "Kisah Klasik untuk Masa Depan",
        "penyanyi" => "Sheila on 7",
        "tahun" => "2000",
        "gambar" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREpAhf4DRa27QJfMgj5MFa2PxdvXA0nv_kZ89mcXNjIg&s=10"
    ],
    [
        "judul" => "Sesuatu yang Tertunda",
        "penyanyi" => "Padi",
        "tahun" => "2001",
        "gambar" => "https://upload.wikimedia.org/wikipedia/id/1/14/Sesuatuyangtertunda.jpg"
    ],
    [
        "judul" => "Lain Dunia",
        "penyanyi" => "Padi",
        "tahun" => "1999",
        "gambar" => "https://upload.wikimedia.org/wikipedia/id/e/e9/Padilaindunia.jpg"
    ],
    [
        "judul" => "Bintang Kehidupan",
        "penyanyi" => "Nike Ardilla",
        "tahun" => "1990",
        "gambar" => "https://i.scdn.co/image/ab67616d0000b2739a5254a95b6e3540f13e94c3"
    ],
    [
        "judul" => "Badai Pasti Berlalu",
        "penyanyi" => "Chrisye",
        "tahun" => "1999",
        "gambar" => "https://upload.wikimedia.org/wikipedia/id/6/67/Badai_Pasti_Berlalu_1999_album.jpg"
    ],
    [
        "judul" => "Bintang di Surga",
        "penyanyi" => "Peterpan",
        "tahun" => "2004",
        "gambar" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdZ9QzRELpfcK2t3DZ0qDbszoU3mwSEFtiSoQjzj2haw&s=10"
    ],
    [
        "judul" => "2x2",
        "penyanyi" => "Gigi",
        "tahun" => "1997",
        "gambar" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTrwNJup4ZGZh0pPl-KZ6PUznU_cxBWMPO-Qbfd7gNmA&s=10"
    ],
    [
        "judul" => "Ethiopia",
        "penyanyi" => "Iwan Fals",
        "tahun" => "1986",
        "gambar" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBTKPMlo20g_KtVYzsFD5SNeRt29qm6kExWKpxkMVgTg&s=10"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Koleksi CD Musik - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="detail-cd.css?v=5">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="halaman-cd">

            <!-- DETAIL UTAMA -->
            <div class="detail-koleksi-box">

                <div class="detail-image-box">
                    <img src="images/cd-musik.jpg" alt="Koleksi CD Musik">
                </div>

                <div class="detail-content-box">

                    <p class="sub-judul">DETAIL KOLEKSI</p>

                    <h1>CD Musik</h1>

                    <p>
                        Compact Disc (CD) merupakan salah satu media penyimpanan
                        musik yang digunakan untuk merekam dan memutar karya musik
                        dalam bentuk digital. Kehadiran CD menjadi bagian dari
                        perkembangan teknologi penyimpanan dan distribusi musik.
                    </p>

                    <p>
                        Melalui koleksi ini, pengunjung dapat mengenal berbagai
                        contoh album musik Indonesia dari sejumlah musisi.
                        Informasi yang ditampilkan meliputi sampul album,
                        nama penyanyi, dan tahun album.
                    </p>

                    <div class="detail-info-grid">

                        <div class="info-row">
                            <span class="label">Jenis Koleksi</span>
                            <span class="nilai">Media Rekaman Audio</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Nilai</span>
                            <span class="nilai">Informasi, Sejarah dan Teknologi</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Periode</span>
                            <span class="nilai">Berbagai periode musik Indonesia</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Media</span>
                            <span class="nilai">Cakram Optik Digital</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMASI CD -->
            <div class="bagian-definisi-box">

                <div class="info-cd-grid">

                    <div class="kartu-info-box">
                        <h2>Tentang CD Musik</h2>
                        <p>
                            CD merupakan media penyimpanan optik yang digunakan
                            untuk menyimpan data digital, termasuk rekaman musik.
                            CD dapat diputar menggunakan perangkat pemutar CD.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Karakteristik Koleksi</h2>
                        <p>
                            Koleksi CD umumnya dilengkapi dengan cakram,
                            sampul album, informasi penyanyi, judul album,
                            serta daftar lagu yang terdapat di dalamnya.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Nilai Sejarah dan Teknologi</h2>
                        <p>
                            CD menjadi salah satu bentuk perkembangan
                            media penyimpanan musik sebelum layanan musik
                            digital semakin banyak digunakan.
                        </p>
                    </div>

                </div>

            </div>

            <!-- DAFTAR ALBUM CD -->
            <div class="bagian-contoh-box">

                <h2>Contoh Koleksi Album CD</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh album musik Indonesia
                    yang ditampilkan berdasarkan sampul, penyanyi,
                    dan tahun album.
                </p>

                <div class="koleksi-grid-box">

                    <?php foreach ($daftarCD as $album) : ?>

                        <article class="kartu-album-box">

                            <div class="wadah-gambar-album">

                                <img
                                    src="<?php echo htmlspecialchars($album['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($album['judul']); ?>"
                                    class="gambar-album-cd"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="gambar-pengganti-cd">
                                    Sampul album tidak dapat ditampilkan
                                </div>

                            </div>

                            <div class="album-info-text">

                                <p class="penyanyi">
                                    <?php echo htmlspecialchars($album['penyanyi']); ?>
                                </p>

                                <p class="judul">
                                    <?php echo htmlspecialchars($album['judul']); ?>
                                </p>

                                <p class="tahun">
                                    Tahun: <?php echo htmlspecialchars($album['tahun']); ?>
                                </p>

                                <a
                                    class="tombol-cari-lagu"
                                    href="https://www.youtube.com/results?search_query=<?php echo urlencode($album['judul'] . ' ' . $album['penyanyi'] . ' album'); ?>"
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
