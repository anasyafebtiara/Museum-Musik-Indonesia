
<?php
require_once __DIR__ . '/../models/koleksi.php';

$koleksi = new Koleksi();

if (isset($_GET['keyword'])) {

    $keyword = trim($_GET['keyword']);

    $dataKoleksi = $koleksi->cariKoleksi($keyword);

    require_once __DIR__ . '/../views/daftar_koleksi.php';

} else {

    header("Location: ../views/daftar_koleksi.php");
    exit();

}
?>
