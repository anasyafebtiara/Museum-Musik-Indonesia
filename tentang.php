
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set("Asia/Jakarta");

// Nama hari
$nama_hari = [
    "Sunday" => "Minggu",
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu"
];

// Nama bulan
$nama_bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

$hari_ini = $nama_hari[date("l")];
$tanggal = date("j") . " " . $nama_bulan[(int) date("n")] . " " . date("Y");
$jam_sekarang = date("H:i:s");

// Jadwal operasional museum
$jadwal = [
    "Senin" => null,
    "Selasa" => ["10:00", "16:00"],
    "Rabu" => ["10:00", "16:00"],
    "Kamis" => ["10:00", "16:00"],
    "Jumat" => ["10:00", "16:00"],
    "Sabtu" => ["10:00", "16:00"],
    "Minggu" => ["10:00", "16:00"]
];

// Fungsi pengecekan jadwal
function cekStatusOperasionalMMI($hari, $jadwal, $hari_ini) {

    if (!array_key_exists($hari, $jadwal)) {
        return [
            "tipe" => "error",
            "pesan" => "Hari tidak valid."
        ];
    }

    if ($jadwal[$hari] === null) {
        return [
            "tipe" => "tutup",
            "pesan" => "Museum TUTUP pada hari " . $hari . "."
        ];
    }

    $jam_buka = $jadwal[$hari][0];
    $jam_tutup = $jadwal[$hari][1];

    if ($hari_ini === $hari) {

        $sekarang = date("H:i");

        if ($sekarang >= $jam_buka && $sekarang < $jam_tutup) {
            return [
                "tipe" => "buka",
                "pesan" => "Museum sedang BEROPERASI (BUKA) hari ini (" . $jam_buka . " – " . $jam_tutup . " WIB)."
            ];
        }

        return [
            "tipe" => "tutup",
            "pesan" => "Museum sedang TUTUP saat ini. Jam operasional hari ini: " . $jam_buka . " – " . $jam_tutup . " WIB."
        ];
    }

    return [
        "tipe" => "info",
        "pesan" => "Jadwal operasional hari " . $hari . ": " . $jam_buka . " – " . $jam_tutup . " WIB."
    ];
}

// Jadwal awal mengikuti hari ini
$hari_pilihan = $hari_ini;
$hasil = cekStatusOperasionalMMI($hari_pilihan, $jadwal, $hari_ini);

// Proses pengecekan hari pilihan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $hari_pilihan = $_POST["hari"] ?? "";

    if (array_key_exists($hari_pilihan, $jadwal)) {
        $hasil = cekStatusOperasionalMMI(
            $hari_pilihan,
            $jadwal,
            $hari_ini
        );
    } else {
        $hasil = [
            "tipe" => "error",
            "pesan" => "Silakan pilih hari yang tersedia."
        ];
    }
}

// Data tiket
$tiket = [
    [
        "kategori" => "WNI Dewasa",
        "harga" => "Rp10.000",
        "ket" => "Berlaku tarif flat"
    ],
    [
        "kategori" => "Anak-anak",
        "harga" => "Rp10.000",
        "ket" => "Sama dengan dewasa"
    ],
    [
        "kategori" => "Wisatawan Asing (WNA / Bule)",
        "harga" => "Rp10.000",
        "ket" => "Tidak ada tarif khusus turis asing"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang MMI - Museum Musik Indonesia</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="beranda.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="tentang.css?v=1">
    <link rel="stylesheet" href="kunjungan.css">
</head>

<body>

<?php include 'layout/header.php'; ?>

<div class="layout-sidebar">

    <?php include 'layout/sidebar.php'; ?>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="konten-utama">

        <main class="tentang-page">

            <!-- BAGIAN PEMBUKA -->
            <section class="tentang-hero">

                <div class="tentang-hero-text">

                    <span class="tentang-label">TENTANG MMI</span>

                    <h1>
                        Tentang Museum<br>
                        Musik Indonesia
                    </h1>

                    <div class="tentang-garis"></div>

                    <p>
                        Museum Musik Indonesia (MMI) merupakan museum
                        yang menyimpan berbagai koleksi yang berkaitan
                        dengan perkembangan musik dan media rekaman.
                        Museum ini menjadi tempat untuk mengenal sejarah
                        musik serta berbagai benda yang memiliki nilai
                        sejarah dan budaya.
                    </p>

                </div>

                <div class="tentang-hero-image">

                    <img
                        src="images/hari-musik-nasional-yuk-lihat-lebih-dekat-museum-musik-indonesia-nULoOokZ56.jpeg"
                        alt="Museum Musik Indonesia">

                    <p>Dokumentasi Museum Musik Indonesia</p>

                </div>

            </section>


            <!-- INFORMASI MUSEUM -->
            <section class="tentang-profil">

                <div class="profil-heading">

                    <h2>Mengenal Museum Musik Indonesia</h2>

                    <p>
                        Informasi singkat mengenai sejarah, lokasi,
                        koleksi, dan tujuan Museum Musik Indonesia.
                    </p>

                </div>

                <div class="tentang-info-grid">

                    <div class="info-item">

                        <h3>📅 Sejarah Singkat</h3>

                        <p>
                            Museum Musik Indonesia berawal dari kegiatan
                            komunitas pecinta musik di Kota Malang.
                            Museum ini kemudian diresmikan pada
                            19 November 2016 sebagai tempat untuk
                            menyimpan, mengenalkan, dan memberikan
                            informasi mengenai berbagai koleksi musik.
                        </p>

                    </div>

                    <div class="info-item">

                        <h3>📍 Lokasi Museum</h3>

                        <p>
                            Pada November 2023, Museum Musik Indonesia
                            berpindah lokasi dari Gedung Kesenian
                            Gajayana lantai 2, Jalan Nusakambangan
                            No. 19, Kota Malang ke Gedung Penunjang
                            Museum Mpu Purwa lantai 2, Perumahan
                            Griya Santa Blok B, Jalan Soekarno Hatta,
                            Kota Malang.
                        </p>

                    </div>

                    <div class="info-item">

                        <h3>💿 Koleksi Museum</h3>

                        <p>
                            Museum Musik Indonesia memiliki koleksi
                            dari Indonesia maupun luar negeri.
                            Koleksi tersebut antara lain berupa
                            piringan hitam, kaset, CD, buku,
                            majalah musik, poster, instrumen musik,
                            audio equipment, serta berbagai benda
                            yang berkaitan dengan musisi.
                        </p>

                    </div>

                    <div class="info-item">

                        <h3>📖 Tujuan Museum</h3>

                        <p>
                            Koleksi yang dimiliki museum dapat digunakan
                            sebagai sumber informasi dan edukasi
                            mengenai perkembangan musik dan media
                            rekaman dari masa ke masa. Melalui koleksi
                            tersebut, pengunjung dapat mengenal
                            perjalanan musik dan berbagai media
                            yang digunakan untuk merekam musik.
                        </p>

                    </div>

                </div>

            </section>


            <!-- INFORMASI KUNJUNGAN MUSEUM -->
            <section class="kunjungan-main">

                <h2 class="kunjungan-title">
                    Informasi Kunjungan Museum
                </h2>

                <p class="kunjungan-sub">
                    Periksa hari, tanggal, waktu, tarif tiket,
                    dan jadwal operasional Museum Musik Indonesia.
                </p>


                <!-- WAKTU SAAT INI -->
                <section class="card-waktu">

                    <div class="icon-clock-big">🕒</div>

                    <h3>Waktu Saat Ini</h3>

                    <p class="waktu-info-text">
                        <strong>Hari:</strong>
                        <?php echo htmlspecialchars($hari_ini); ?>
                    </p>

                    <p class="waktu-info-text">
                        <strong>Tanggal:</strong>
                        <?php echo htmlspecialchars($tanggal); ?>
                    </p>

                    <div class="jam-digital">

                        <span>🕒</span>

                        <span id="jam-live">
                            <?php echo htmlspecialchars($jam_sekarang); ?>
                        </span>

                        <span class="label-wib">WIB</span>

                    </div>

                </section>


                <!-- CEK JADWAL MUSEUM -->
                <section class="card-jadwal">

                    <h3>Cek Jadwal Museum</h3>

                    <form method="POST" action="">

                        <label for="hari">
                            Pilih hari kunjungan:
                        </label>

                        <div class="form-group-jadwal">

                            <select
                                name="hari"
                                id="hari"
                                class="select-hari"
                                required>

                                <?php foreach ($nama_hari as $hari): ?>

                                    <option
                                        value="<?php echo htmlspecialchars($hari); ?>"
                                        <?php echo ($hari_pilihan === $hari) ? "selected" : ""; ?>>

                                        <?php echo htmlspecialchars($hari); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button type="submit" class="btn-cek">
                                Periksa Jadwal
                            </button>

                        </div>

                    </form>

                    <?php
                    $alert_class = "alert-info";

                    if ($hasil["tipe"] === "buka") {
                        $alert_class = "alert-buka";
                    } elseif ($hasil["tipe"] === "tutup") {
                        $alert_class = "alert-tutup";
                    } elseif ($hasil["tipe"] === "error") {
                        $alert_class = "alert-error";
                    }
                    ?>

                    <div class="alert-hasil <?php echo $alert_class; ?>">

                        <strong>Hasil pemeriksaan:</strong>

                        <div>
                            <?php echo htmlspecialchars($hasil["pesan"]); ?>
                        </div>

                    </div>

                </section>


                <!-- TABEL TIKET -->
                <section class="card-tiket">

                    <h3>Ringkasan Ketentuan Tiket Masuk MMI Malang</h3>

                    <p class="sub">
                        Tarif tiket masuk resmi berlaku untuk seluruh
                        pengunjung Museum Musik Indonesia.
                    </p>

                    <div class="tabel-tiket-wrapper">

                        <table class="tabel-tiket">

                            <thead>

                                <tr>
                                    <th>Kategori Pengunjung</th>
                                    <th>Harga Tiket Masuk</th>
                                    <th>Keterangan</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($tiket as $row): ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?php echo htmlspecialchars($row["kategori"]); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge-harga">
                                                <?php echo htmlspecialchars($row["harga"]); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row["ket"]); ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                    <p class="catatan-keterangan">
                        <strong>Catatan:</strong>
                        Pastikan jadwal operasional telah dikonfirmasi
                        kepada pihak museum sebelum digunakan sebagai
                        informasi resmi kunjungan grup atau rombongan.
                    </p>

                </section>

            </section>


            <!-- BAGIAN PENUTUP -->
            <section class="tentang-penutup">

                <h2>Jelajahi Koleksi Musik Indonesia</h2>

                <p>
                    Kenali berbagai koleksi yang menyimpan cerita
                    perjalanan dan perkembangan musik dari masa ke masa.
                </p>

                <a href="koleksi.php">Lihat Koleksi</a>

            </section>

        </main>

    </div>

</div>


<!-- SCRIPT JAM DIGITAL -->
<script>
function updateClock() {

    const now = new Date();

    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');

    const timeString = hours + ':' + minutes + ':' + seconds;

    const clockElement = document.getElementById('jam-live');

    if (clockElement) {
        clockElement.textContent = timeString;
    }
}

setInterval(updateClock, 1000);
</script>

<?php include 'layout/footer.php'; ?>

</body>
</html>
