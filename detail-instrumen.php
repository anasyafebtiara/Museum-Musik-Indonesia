
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$daftarTradisional = [
    [
        "nama" => "Gamelan",
        "asal" => "Jawa dan Bali",
        "bahan" => "Perunggu, besi, dan kayu",
        "cara" => "Dipukul",
        "fungsi" => "Mengiringi pertunjukan wayang, tari, upacara adat, dan kesenian tradisional.",
        "deskripsi" => "Gamelan merupakan seperangkat alat musik tradisional yang dimainkan bersama-sama. Instrumennya terdiri dari gong, kenong, saron, bonang, dan alat musik lainnya.",
        "gambar" => "instrumen-gamelan.jpg"
    ],
    [
        "nama" => "Angklung",
        "asal" => "Jawa Barat",
        "bahan" => "Bambu",
        "cara" => "Digoyangkan",
        "fungsi" => "Dimainkan dalam pertunjukan musik dan kegiatan budaya.",
        "deskripsi" => "Angklung adalah alat musik tradisional yang terbuat dari bambu. Bunyi dihasilkan dari tabung-tabung bambu yang bergetar ketika angklung digoyangkan.",
        "gambar" => "instrumen-angklung.jpg"
    ],
    [
        "nama" => "Sasando",
        "asal" => "Pulau Rote, Nusa Tenggara Timur",
        "bahan" => "Bambu, daun lontar, dan senar",
        "cara" => "Dipetik",
        "fungsi" => "Mengiringi lagu daerah dan pertunjukan musik tradisional.",
        "deskripsi" => "Sasando merupakan alat musik petik khas Pulau Rote. Alat musik ini memiliki tabung bambu sebagai tempat senar dan daun lontar sebagai resonator.",
        "gambar" => "instrumen-sasando.jpg"
    ],
    [
        "nama" => "Kecapi",
        "asal" => "Jawa Barat",
        "bahan" => "Kayu dan senar",
        "cara" => "Dipetik",
        "fungsi" => "Mengiringi tembang dan musik tradisional Sunda.",
        "deskripsi" => "Kecapi merupakan alat musik berdawai yang dimainkan dengan cara dipetik. Alat musik ini sering digunakan untuk mengiringi lagu-lagu tradisional Sunda.",
        "gambar" => "instrumen-kecapi.jpg"
    ],
    [
        "nama" => "Kendang",
        "asal" => "Tradisi musik Jawa dan Sunda",
        "bahan" => "Kayu dan kulit hewan",
        "cara" => "Dipukul menggunakan tangan",
        "fungsi" => "Mengatur irama dan tempo permainan musik.",
        "deskripsi" => "Kendang adalah alat musik perkusi berbentuk tabung yang memiliki membran pada kedua sisinya. Kendang berperan dalam mengatur tempo dan pola irama.",
        "gambar" => "instrumen-kendang.jpg"
    ]
];

$daftarModern = [
    [
        "nama" => "Gitar Listrik",
        "asal" => "Berkembang di Amerika Serikat",
        "bahan" => "Kayu, logam, dan komponen elektronik",
        "cara" => "Dipetik",
        "fungsi" => "Memainkan melodi dan ritme musik.",
        "deskripsi" => "Gitar listrik menggunakan pickup untuk mengubah getaran senar menjadi sinyal listrik. Instrumen ini banyak digunakan dalam musik rock, pop, dan jazz.",
        "gambar" => "instrumen-gitar-listrik.jpg"
    ],
    [
        "nama" => "Piano",
        "asal" => "Italia",
        "bahan" => "Kayu, logam, dan kain felt",
        "cara" => "Menekan tuts",
        "fungsi" => "Memainkan melodi, harmoni, dan iringan musik.",
        "deskripsi" => "Piano adalah alat musik yang dimainkan melalui tuts. Ketika tuts ditekan, mekanisme di dalam piano menggerakkan palu kecil untuk memukul senar.",
        "gambar" => "instrumen-piano.jpg"
    ],
    [
        "nama" => "Drum Set",
        "asal" => "Berkembang dalam musik modern di Amerika Serikat",
        "bahan" => "Kayu, logam, dan membran sintetis",
        "cara" => "Dipukul menggunakan stik dan pedal",
        "fungsi" => "Menjaga ketukan, tempo, dan irama lagu.",
        "deskripsi" => "Drum set merupakan kumpulan alat musik perkusi yang terdiri dari snare drum, bass drum, tom-tom, hi-hat, dan simbal.",
        "gambar" => "instrumen-drum-set.jpg"
    ],
    [
        "nama" => "Bass",
        "asal" => "Berkembang di Amerika Serikat",
        "bahan" => "Kayu, logam, dan komponen elektronik",
        "cara" => "Dipetik",
        "fungsi" => "Menghasilkan nada rendah dan memperkuat dasar irama musik.",
        "deskripsi" => "Bass merupakan alat musik berdawai yang menghasilkan nada rendah. Instrumen ini membantu membangun hubungan antara irama dan harmoni lagu.",
        "gambar" => "instrumen-bass.jpg"
    ],
    [
        "nama" => "Keyboard",
        "asal" => "Berkembang melalui teknologi alat musik elektronik",
        "bahan" => "Plastik, logam, dan komponen elektronik",
        "cara" => "Menekan tuts",
        "fungsi" => "Memainkan melodi, harmoni, dan berbagai suara instrumen.",
        "deskripsi" => "Keyboard adalah alat musik elektronik yang memiliki tuts seperti piano. Instrumen ini dapat menghasilkan beragam suara alat musik.",
        "gambar" => "instrumen-keyboard.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Koleksi Instrumen Musik - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="detail-instrumen.css?v=11">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="halaman-instrumen">

            <!-- DETAIL UTAMA -->
            <div class="detail-koleksi-box">

                <div class="detail-image-box">
                    <img src="images/instrumen.jpg" alt="Koleksi Instrumen Musik">
                </div>

                <div class="detail-content-box">

                    <p class="sub-judul">DETAIL KOLEKSI</p>

                    <h1>Instrumen Musik</h1>

                    <p>
                        Instrumen musik merupakan alat yang digunakan untuk
                        menghasilkan bunyi dan menciptakan berbagai bentuk musik.
                        Setiap instrumen memiliki karakteristik, bahan,
                        cara memainkan, dan fungsi yang berbeda.
                    </p>

                    <p>
                        Pada halaman ini, koleksi instrumen dibagi menjadi dua
                        kelompok, yaitu alat musik tradisional dan alat musik modern.
                        Keduanya menunjukkan keberagaman alat musik serta
                        perkembangan cara bermusik dari masa ke masa.
                    </p>

                    <div class="detail-info-grid">

                        <div class="info-row">
                            <span class="label">Jenis Koleksi</span>
                            <span class="nilai">Alat Musik</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Pengelompokan</span>
                            <span class="nilai">Tradisional dan Modern</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Informasi Koleksi</span>
                            <span class="nilai">Asal, Bahan dan Fungsi</span>
                        </div>

                        <div class="info-row">
                            <span class="label">Cara Memainkan</span>
                            <span class="nilai">Dipukul, Dipetik dan Ditekan</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- INFORMASI INSTRUMEN -->
            <div class="bagian-definisi-box">

                <div class="info-instrumen-grid">

                    <div class="kartu-info-box">
                        <h2>Tentang Instrumen Musik</h2>
                        <p>
                            Instrumen musik merupakan alat yang digunakan
                            untuk menghasilkan bunyi dalam kegiatan bermusik.
                            Setiap alat musik memiliki bentuk dan karakteristik
                            yang berbeda sesuai dengan jenisnya.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Karakteristik Koleksi</h2>
                        <p>
                            Instrumen musik memiliki beragam bahan,
                            bentuk, dan cara memainkan. Ada alat musik
                            yang dimainkan dengan dipukul, dipetik,
                            digoyangkan, maupun menekan tuts.
                        </p>
                    </div>

                    <div class="kartu-info-box">
                        <h2>Nilai Sejarah dan Budaya</h2>
                        <p>
                            Instrumen musik mencerminkan perkembangan
                            kebudayaan dan teknologi. Alat musik tradisional
                            berkaitan dengan identitas daerah, sedangkan
                            alat musik modern menunjukkan perkembangan
                            dalam dunia musik.
                        </p>
                    </div>

                </div>

            </div>

            <!-- INSTRUMEN TRADISIONAL -->
            <section class="bagian-contoh-box">

                <h2>Instrumen Musik Tradisional</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh alat musik tradisional
                    dari berbagai daerah di Indonesia.
                </p>

                <div class="koleksi-grid-box">

                    <?php foreach ($daftarTradisional as $alat) : ?>

                        <article class="kartu-instrumen-box">

                            <div class="wadah-gambar-instrumen">
                                <img
                                    src="images/<?php echo htmlspecialchars($alat['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($alat['nama']); ?>"
                                    loading="lazy"
                                >
                            </div>

                            <div class="info-instrumen-text">

                                <span class="jenis-instrumen">
                                    Tradisional
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($alat['nama']); ?>
                                </h3>

                                <p class="deskripsi-instrumen">
                                    <?php echo htmlspecialchars($alat['deskripsi']); ?>
                                </p>

                                <div class="detail-info-instrumen">
                                    <p><strong>Asal:</strong> <?php echo htmlspecialchars($alat['asal']); ?></p>
                                    <p><strong>Bahan:</strong> <?php echo htmlspecialchars($alat['bahan']); ?></p>
                                    <p><strong>Cara memainkan:</strong> <?php echo htmlspecialchars($alat['cara']); ?></p>
                                    <p><strong>Fungsi:</strong> <?php echo htmlspecialchars($alat['fungsi']); ?></p>
                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- INSTRUMEN MODERN -->
            <section class="bagian-contoh-box">

                <h2>Instrumen Musik Modern</h2>

                <p class="contoh-sub">
                    Berikut beberapa contoh alat musik yang banyak
                    digunakan dalam musik modern.
                </p>

                <div class="koleksi-grid-box">

                    <?php foreach ($daftarModern as $alat) : ?>

                        <article class="kartu-instrumen-box">

                            <div class="wadah-gambar-instrumen">
                                <img
                                    src="images/<?php echo htmlspecialchars($alat['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($alat['nama']); ?>"
                                    loading="lazy"
                                >
                            </div>

                            <div class="info-instrumen-text">

                                <span class="jenis-instrumen jenis-modern">
                                    Modern
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($alat['nama']); ?>
                                </h3>

                                <p class="deskripsi-instrumen">
                                    <?php echo htmlspecialchars($alat['deskripsi']); ?>
                                </p>

                                <div class="detail-info-instrumen">
                                    <p><strong>Asal:</strong> <?php echo htmlspecialchars($alat['asal']); ?></p>
                                    <p><strong>Bahan:</strong> <?php echo htmlspecialchars($alat['bahan']); ?></p>
                                    <p><strong>Cara memainkan:</strong> <?php echo htmlspecialchars($alat['cara']); ?></p>
                                    <p><strong>Fungsi:</strong> <?php echo htmlspecialchars($alat['fungsi']); ?></p>
                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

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
