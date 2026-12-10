
<?php
session_start();

// Memastikan pengguna sudah login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Menghubungkan database
require_once __DIR__ . '/Service/database.php';

// Mengambil 3 koleksi terbaru dari database
$queryKoleksi = mysqli_query(
    $conn,
    "SELECT * FROM koleksi_mmi
     ORDER BY id_koleksi DESC
     LIMIT 3"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda - Museum Musik Indonesia</title>

    <!-- CSS -->
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="footer.css">

</head>

<body>

    <!-- HEADER -->
    <?php include 'layout/header.php'; ?>


    <!-- AREA SIDEBAR DAN KONTEN -->
    <div class="layout-sidebar">

        <!-- SIDEBAR -->
        <?php include 'layout/sidebar.php'; ?>

        <!-- OVERLAY -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>


        <!-- KONTEN UTAMA -->
        <div class="konten-utama">

            <main>

                <!-- HERO -->
                <section class="hero-beranda">

                    <div class="hero-overlay"></div>

                    <div class="hero-content">

                        <span class="hero-label">
                            MUSEUM MUSIK INDONESIA
                        </span>

                        <h1>
                            Jelajahi Sejarah<br>
                            Musik Indonesia
                        </h1>

                        <p>
                            Selamat datang di Museum Musik Indonesia!
                            Kenali perjalanan musik Indonesia melalui berbagai
                            koleksi bersejarah yang menyimpan cerita dan
                            perkembangan musik dari masa ke masa.
                        </p>

                        <a href="koleksi.php" class="btn-hero">
                            JELAJAHI KOLEKSI
                        </a>

                    </div>

                </section>


                <!-- KOLEKSI UNGGULAN -->
                <section class="koleksi-unggulan-beranda">

                    <div class="judul-unggulan">

                        <span>JELAJAHI WARISAN MUSIK</span>

                        <h2>Koleksi Unggulan</h2>

                        <p>
                            Mengenal perjalanan musik Indonesia melalui
                            berbagai koleksi bersejarah.
                        </p>

                    </div>


                    <div class="unggulan-container">

                        <!-- PIRINGAN HITAM -->
                        <article class="unggulan-card">

                            <img
                                src="images/piringan-hitam.jpg"
                                alt="Koleksi piringan hitam"
                            >

                            <div class="unggulan-info">

                                <h3>Piringan Hitam</h3>

                                <p>
                                    Menyimpan rekaman musik dari masa ke masa
                                    dengan nilai sejarah.
                                </p>

                                <a href="detail-piringan.php">
                                    Lihat Detail →
                                </a>

                            </div>

                        </article>


                        <!-- KASET -->
                        <article class="unggulan-card">

                            <img
                                src="images/kaset2.jpg"
                                alt="Koleksi kaset musik"
                            >

                            <div class="unggulan-info">

                                <h3>Kaset</h3>

                                <p>
                                    Media rekaman yang menjadi bagian dari
                                    perkembangan musik Indonesia.
                                </p>

                                <a href="detail-kaset.php">
                                    Lihat Detail →
                                </a>

                            </div>

                        </article>


                        <!-- INSTRUMEN MUSIK -->
                        <article class="unggulan-card">

                            <img
                                src="images/instrumen.jpg"
                                alt="Koleksi instrumen musik"
                            >

                            <div class="unggulan-info">

                                <h3>Instrumen Musik</h3>

                                <p>
                                    Beragam alat musik yang memiliki cerita
                                    dan karakter tersendiri.
                                </p>

                                <a href="detail-instrumen.php">
                                    Lihat Detail →
                                </a>

                            </div>

                        </article>

                    </div>


                    <div class="tombol-semua-koleksi">

                        <a href="koleksi.php">
                            Jelajahi Semua Koleksi →
                        </a>

                    </div>

                </section>


                <!-- KOLEKSI TERBARU -->
                <section class="koleksi-terbaru-beranda">

                    <div class="judul-unggulan">

                        <span>KOLEKSI MUSEUM</span>

                        <h2>Koleksi Terbaru</h2>

                        <p>
                            Lihat berbagai koleksi terbaru yang telah
                            ditambahkan ke katalog Museum Musik Indonesia.
                        </p>

                    </div>


                    <div class="koleksi-terbaru-container">

                        <?php if ($queryKoleksi && mysqli_num_rows($queryKoleksi) > 0): ?>

                            <?php while ($koleksi = mysqli_fetch_assoc($queryKoleksi)): ?>

                                <article class="koleksi-terbaru-card">

                                    <div class="koleksi-terbaru-info">

                                        <span class="kategori-terbaru">
                                            <?= htmlspecialchars($koleksi['kategori_koleksi']); ?>
                                        </span>

                                        <h3>
                                            <?= htmlspecialchars($koleksi['judul_koleksi']); ?>
                                        </h3>

                                        <p>
                                            Nomor Inventaris:
                                            <?= htmlspecialchars($koleksi['nomor_inventaris']); ?>
                                        </p>

                                        <p>
                                            Tahun Perolehan:
                                            <?= htmlspecialchars($koleksi['tahun_perolehan']); ?>
                                        </p>

                                        <a href="koleksi.php">
                                            Lihat di Katalog →
                                        </a>

                                    </div>

                                </article>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <p class="koleksi-kosong">
                                Belum ada koleksi yang ditambahkan.
                            </p>

                        <?php endif; ?>

                    </div>


                    <div class="tombol-semua-koleksi">

                        <a href="koleksi.php">
                            Jelajahi Semua Koleksi →
                        </a>

                    </div>

                </section>


                <!-- LOKASI MUSEUM -->
                <section class="lokasi-beranda" id="lokasi">

                    <div class="lokasi-judul">

                        <span>TEMUKAN KAMI</span>

                        <h2>Lokasi Museum Musik Indonesia</h2>

                        <p>
                            Kunjungi Museum Musik Indonesia dan kenali
                            lebih dekat perjalanan sejarah musik.
                        </p>

                    </div>


                    <div class="lokasi-konten">

                        <div class="lokasi-info">

                            <h3>Museum Musik Indonesia</h3>

                            <p>
                                Gedung Penunjang Museum Mpu Purwa,
                                Perumahan Griya Santa Blok B,
                                Jalan Soekarno Hatta, Malang,
                                Jawa Timur.
                            </p>

                            <a
                                href="https://www.google.com/maps/search/?api=1&query=Museum+Musik+Indonesia+Malang"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Lihat Petunjuk Lokasi →
                            </a>

                        </div>


                        <div class="lokasi-peta">

                            <iframe
                                src="https://www.google.com/maps?q=Museum+Musik+Indonesia+Malang&output=embed"
                                title="Peta lokasi Museum Musik Indonesia"
                                loading="lazy"
                                allowfullscreen>
                            </iframe>

                        </div>

                    </div>

                </section>


                <!-- KONTAK -->
                <section class="kontak-beranda" id="kontak">

                    <span>HUBUNGI KAMI</span>

                    <h2>Museum Musik Indonesia</h2>

                    <p>
                        Ikuti informasi dan kegiatan Museum Musik Indonesia
                        melalui situs resmi museum.
                    </p>

                    <a
                        href="https://museummusikindonesia.id/"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Kunjungi Situs Resmi →
                    </a>

                </section>

            </main>

        </div>

    </div>


    <!-- FOOTER -->
    <?php include 'layout/footer.php'; ?>

</body>
</html>
