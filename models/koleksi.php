
<?php
require_once __DIR__ . '/../Service/database.php';

class Koleksi {

    // ==========================================
    // MENAMBAHKAN KOLEKSI
    // ==========================================

    public function tambahKoleksi(
        $nomor,
        $judul,
        $tahun,
        $kategori,
        $pencipta = '',
        $deskripsi = '',
        $gambar = ''
    ) {
        global $conn;

        try {
            mysqli_begin_transaction($conn);

            // Menyimpan data utama koleksi
            $query = "INSERT INTO koleksi_mmi
                (
                    nomor_inventaris,
                    judul_koleksi,
                    tahun_perolehan,
                    kategori_koleksi,
                    deskripsi_koleksi,
                    gambar_koleksi
                )
                VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $nomor,
                $judul,
                $tahun,
                $kategori,
                $deskripsi,
                $gambar
            );

            mysqli_stmt_execute($stmt);

            // Mengambil ID koleksi yang baru disimpan
            $idKoleksi = mysqli_insert_id($conn);

            mysqli_stmt_close($stmt);

            // Menyimpan pencipta jika diisi
            if (trim($pencipta) !== '') {

                // Memeriksa pencipta yang sudah tersedia
                $queryPencipta = "SELECT id_pencipta
                                  FROM pencipta
                                  WHERE nama_pencipta = ?
                                  LIMIT 1";

                $stmtPencipta = mysqli_prepare(
                    $conn,
                    $queryPencipta
                );

                mysqli_stmt_bind_param(
                    $stmtPencipta,
                    "s",
                    $pencipta
                );

                mysqli_stmt_execute($stmtPencipta);

                $resultPencipta = mysqli_stmt_get_result(
                    $stmtPencipta
                );

                $dataPencipta = mysqli_fetch_assoc(
                    $resultPencipta
                );

                mysqli_stmt_close($stmtPencipta);

                if ($dataPencipta) {

                    $idPencipta = $dataPencipta['id_pencipta'];

                } else {

                    // Menambahkan pencipta baru
                    $queryTambahPencipta = "INSERT INTO pencipta
                                            (nama_pencipta)
                                            VALUES (?)";

                    $stmtTambahPencipta = mysqli_prepare(
                        $conn,
                        $queryTambahPencipta
                    );

                    mysqli_stmt_bind_param(
                        $stmtTambahPencipta,
                        "s",
                        $pencipta
                    );

                    mysqli_stmt_execute(
                        $stmtTambahPencipta
                    );

                    $idPencipta = mysqli_insert_id($conn);

                    mysqli_stmt_close(
                        $stmtTambahPencipta
                    );
                }

                // Menghubungkan koleksi dengan penciptanya
                $queryRelasi = "INSERT INTO koleksi_pencipta
                                (id_koleksi, id_pencipta, peran)
                                VALUES (?, ?, 'Pencipta')";

                $stmtRelasi = mysqli_prepare(
                    $conn,
                    $queryRelasi
                );

                mysqli_stmt_bind_param(
                    $stmtRelasi,
                    "ii",
                    $idKoleksi,
                    $idPencipta
                );

                mysqli_stmt_execute($stmtRelasi);

                mysqli_stmt_close($stmtRelasi);
            }

            mysqli_commit($conn);

            return true;

        } catch (mysqli_sql_exception $e) {

            mysqli_rollback($conn);

            // Nomor inventaris sudah digunakan
            if ($e->getCode() == 1062) {
                return "duplicate";
            }

            return false;
        }
    }


    // ==========================================
    // MENAMPILKAN SELURUH KOLEKSI
    // ==========================================

    public function tampilSemuaKoleksi() {
        global $conn;

        $query = "SELECT *
                  FROM koleksi_mmi
                  ORDER BY id_koleksi ASC";

        return mysqli_query($conn, $query);
    }


    // ==========================================
    // MENGAMBIL KOLEKSI BERDASARKAN ID
    // ==========================================

    public function tampilKoleksiById($id) {
        global $conn;

        $query = "SELECT *
                  FROM koleksi_mmi
                  WHERE id_koleksi = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $id
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }


    // ==========================================
    // MENAMPILKAN KOLEKSI BERDASARKAN KATEGORI
    // ==========================================

    public function tampilKoleksiByKategori($kategori) {
        global $conn;

        $query = "SELECT *
                  FROM koleksi_mmi
                  WHERE kategori_koleksi = ?
                  ORDER BY id_koleksi ASC";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $kategori
        );

        mysqli_stmt_execute($stmt);

        return mysqli_stmt_get_result($stmt);
    }


    // ==========================================
    // MENGEDIT KOLEKSI BESERTA GAMBAR
    // ==========================================

    public function editKoleksi(
        $id,
        $nomor,
        $judul,
        $tahun,
        $kategori,
        $gambar = ''
    ) {
        global $conn;

        $query = "UPDATE koleksi_mmi
                  SET
                      nomor_inventaris = ?,
                      judul_koleksi = ?,
                      tahun_perolehan = ?,
                      kategori_koleksi = ?,
                      gambar_koleksi = ?
                  WHERE id_koleksi = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $nomor,
            $judul,
            $tahun,
            $kategori,
            $gambar,
            $id
        );

        $hasil = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $hasil;
    }


    // ==========================================
    // MENGHAPUS KOLEKSI
    // ==========================================

    public function hapusKoleksi($id) {
        global $conn;

        $query = "DELETE FROM koleksi_mmi
                  WHERE id_koleksi = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $id
        );

        $hasil = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $hasil;
    }


    // ==========================================
    // MENCARI KOLEKSI
    // ==========================================

    public function cariKoleksi($keyword) {
        global $conn;

        $query = "SELECT *
                  FROM koleksi_mmi
                  WHERE nomor_inventaris LIKE ?
                  OR judul_koleksi LIKE ?
                  ORDER BY id_koleksi ASC";

        $stmt = mysqli_prepare($conn, $query);

        $keyword = "%" . $keyword . "%";

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $keyword,
            $keyword
        );

        mysqli_stmt_execute($stmt);

        return mysqli_stmt_get_result($stmt);
    }

}
?>
