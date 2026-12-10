
<?php
require_once __DIR__ . '/../models/koleksi.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $koleksi = new Koleksi();

    if ($koleksi->hapusKoleksi($id)) {

        echo "<script>
            alert('Data koleksi berhasil dihapus!');
            window.location.href='../views/daftar_koleksi.php';
        </script>";

    } else {

        echo "Gagal menghapus koleksi.";

    }

} else {

    echo "ID koleksi tidak ditemukan.";

}
?>
