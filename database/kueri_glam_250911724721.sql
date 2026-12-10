FROM koleksi_mmi
WHERE tahun_perolehan IS NOT NULL;

SELECT
    id_kategori,
    nama_kategori
FROM kategori_mmi;

SELECT
    koleksi_mmi.nomor_inventaris,
    koleksi_mmi.judul_koleksi,
    kategori_mmi.nama_kategori,
    koleksi_mmi.tahun_perolehan
FROM koleksi_mmi
INNER JOIN kategori_mmi
    ON koleksi_mmi.id_kategori_fk = kategori_mmi.id_kategori
WHERE koleksi_mmi.tahun_perolehan IS NOT NULL
ORDER BY koleksi_mmi.tahun_perolehan DESC
LIMIT 10;