
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../models/koleksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    header("Location: ../views/daftar_koleksi.php");
    exit;
}

$koleksi = new Koleksi();

$id = (int) ($_POST['id_koleksi'] ?? 0);
$nomor = trim($_POST['nomor_inventaris'] ?? '');
$judul = trim($_POST['judul_koleksi'] ?? '');
$tahun = trim($_POST['tahun_perolehan'] ?? '');
$kategori = trim($_POST['kategori_koleksi'] ?? '');

if ($tahun === '') {
    $tahun = null;
}

// Validasi data wajib
if ($id <= 0 || $nomor === '' || $judul === '' || $kategori === '') {
    echo "<script>
        alert('Mohon lengkapi data koleksi!');
        window.location.href='../views/edit_koleksi.php?id=$id';
    </script>";
    exit;
}

// Mengambil data koleksi lama
$dataLama = $koleksi->tampilKoleksiById($id);

if (!$dataLama) {
    die("Data koleksi tidak ditemukan.");
}

$gambarLama = $dataLama['gambar_koleksi'] ?? '';
$namaGambar = $gambarLama;

// Folder penyimpanan gambar
$folderGambar = __DIR__ . '/../images/';

if (!is_dir($folderGambar)) {
    mkdir($folderGambar, 0755, true);
}

// Memproses gambar baru jika dipilih
if (
    isset($_FILES['gambar_koleksi']) &&
    $_FILES['gambar_koleksi']['error'] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES['gambar_koleksi']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>
            alert('Gambar gagal diunggah!');
            window.location.href='../views/edit_koleksi.php?id=$id';
        </script>";
        exit;
    }

    // Validasi ukuran maksimal 5 MB
    if ($_FILES['gambar_koleksi']['size'] > 5 * 1024 * 1024) {
        echo "<script>
            alert('Ukuran gambar maksimal 5 MB!');
            window.location.href='../views/edit_koleksi.php?id=$id';
        </script>";
        exit;
    }

    // Validasi format gambar
    $tipeFile = mime_content_type(
        $_FILES['gambar_koleksi']['tmp_name']
    );

    $daftarTipe = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($daftarTipe[$tipeFile])) {
        echo "<script>
            alert('Format gambar harus JPG, PNG, atau WEBP!');
            window.location.href='../views/edit_koleksi.php?id=$id';
        </script>";
        exit;
    }

    // Membuat nama gambar baru
    $ekstensi = $daftarTipe[$tipeFile];
    $namaGambar = 'koleksi_' . uniqid() . '.' . $ekstensi;

    $tujuanGambar = $folderGambar . $namaGambar;

    if (!move_uploaded_file(
        $_FILES['gambar_koleksi']['tmp_name'],
        $tujuanGambar
    )) {
        echo "<script>
            alert('Gambar tidak berhasil disimpan!');
            window.location.href='../views/edit_koleksi.php?id=$id';
        </script>";
        exit;
    }
}

// Memperbarui data koleksi
$hasil = $koleksi->editKoleksi(
    $id,
    $nomor,
    $judul,
    $tahun,
    $kategori,
    $namaGambar
);

if ($hasil) {

    echo "<script>
        alert('Data koleksi berhasil diperbarui!');
        window.location.href='../views/daftar_koleksi.php';
    </script>";
    exit;

} else {

    // Menghapus gambar baru jika database gagal diperbarui
    if ($namaGambar !== $gambarLama && $namaGambar !== '') {
        $fileBaru = $folderGambar . $namaGambar;

        if (is_file($fileBaru)) {
            unlink($fileBaru);
        }
    }

    echo "<script>
        alert('Gagal memperbarui koleksi. Periksa kembali data yang dimasukkan.');
        window.location.href='../views/edit_koleksi.php?id=$id';
    </script>";
    exit;
}
?>
