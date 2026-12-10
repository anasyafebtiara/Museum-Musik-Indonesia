
<?php
require_once __DIR__ . '/../models/koleksi.php';

if (isset($_POST['simpan'])) {

    // Mengambil data dari form
    $nomor = trim($_POST['nomor_inventaris'] ?? '');
    $judul = trim($_POST['judul_koleksi'] ?? '');
    $tahun = trim($_POST['tahun_perolehan'] ?? '');
    $kategori = trim($_POST['kategori_koleksi'] ?? '');
    $pencipta = trim($_POST['nama_pencipta'] ?? '');
    $deskripsi = trim($_POST['deskripsi_koleksi'] ?? '');

    // Tahun boleh dikosongkan
    $tahun = ($tahun === '') ? null : $tahun;

    // Validasi data wajib
    if (
        $nomor === '' ||
        $judul === '' ||
        $kategori === ''
    ) {
        echo "<script>
            alert('Nomor inventaris, judul, dan kategori wajib diisi!');
            window.location.href='../tambah_koleksi.php';
        </script>";
        exit;
    }

    // Menyiapkan folder penyimpanan gambar
    $folderGambar = __DIR__ . '/../images/';

    if (!is_dir($folderGambar)) {
        mkdir($folderGambar, 0755, true);
    }

    $namaGambar = '';

    // Memproses gambar jika pengguna mengunggah file
    if (
        isset($_FILES['gambar_koleksi']) &&
        $_FILES['gambar_koleksi']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['gambar_koleksi']['error'] !== UPLOAD_ERR_OK) {
            echo "<script>
                alert('Gambar gagal diunggah. Silakan coba kembali.');
                window.location.href='../tambah_koleksi.php';
            </script>";
            exit;
        }

        // Membatasi ukuran gambar maksimal 5 MB
        if ($_FILES['gambar_koleksi']['size'] > 5 * 1024 * 1024) {
            echo "<script>
                alert('Ukuran gambar maksimal 5 MB!');
                window.location.href='../tambah_koleksi.php';
            </script>";
            exit;
        }

        // Memeriksa jenis file gambar
        $tipeFile = mime_content_type($_FILES['gambar_koleksi']['tmp_name']);

        $daftarTipe = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($daftarTipe[$tipeFile])) {
            echo "<script>
                alert('Format gambar harus JPG, PNG, atau WEBP!');
                window.location.href='../tambah_koleksi.php';
            </script>";
            exit;
        }

        // Membuat nama file unik
        $ekstensi = $daftarTipe[$tipeFile];
        $namaGambar = 'koleksi_' . uniqid() . '.' . $ekstensi;

        $tujuanGambar = $folderGambar . $namaGambar;

        if (!move_uploaded_file(
            $_FILES['gambar_koleksi']['tmp_name'],
            $tujuanGambar
        )) {
            echo "<script>
                alert('Gambar tidak berhasil disimpan!');
                window.location.href='../tambah_koleksi.php';
            </script>";
            exit;
        }
    }

    // Menyimpan data koleksi ke database
    $koleksi = new Koleksi();

    $hasil = $koleksi->tambahKoleksi(
        $nomor,
        $judul,
        $tahun,
        $kategori,
        $pencipta,
        $deskripsi,
        $namaGambar
    );

    if ($hasil === true) {

        echo "<script>
            alert('Koleksi berhasil ditambahkan!');
            window.location.href='../tambah_koleksi.php';
        </script>";

    } elseif ($hasil === "duplicate") {

        // Menghapus gambar jika penyimpanan gagal karena nomor duplikat
        if ($namaGambar !== '' && file_exists($folderGambar . $namaGambar)) {
            unlink($folderGambar . $namaGambar);
        }

        echo "<script>
            alert('Nomor inventaris sudah digunakan. Silakan gunakan nomor lain.');
            window.location.href='../tambah_koleksi.php';
        </script>";

    } else {

        // Menghapus gambar jika data gagal disimpan
        if ($namaGambar !== '' && file_exists($folderGambar . $namaGambar)) {
            unlink($folderGambar . $namaGambar);
        }

        echo "<script>
            alert('Gagal menambahkan koleksi. Silakan coba kembali.');
            window.location.href='../tambah_koleksi.php';
        </script>";
    }

    exit;
}

header("Location: ../tambah_koleksi.php");
exit;
?>
