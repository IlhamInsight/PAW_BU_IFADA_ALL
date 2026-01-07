<?php
require_once('koneksi.php');

function get_lokasi()
{
    $stmt = DBH->prepare("SELECT * FROM region");
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_lokasi_by_search($db, $keyword)
{
    $sql = "SELECT *, namaZone, jumlahField

    FROM
        region r
    JOIN zone z ON r.idRegion = z.idRegion
    WHERE
        r.lokasiRegion LIKE :keyword
    ORDER BY
        r.idRegion";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':keyword' => '%'. $keyword . '%'
    ]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

function validate_lokasi(&$errors, $keyword)
{
    $pattern = "/^[ a-zA-Z]{3,}$/";
    if (empty(trim($keyword ?? ''))) {
        $errors['keyword'] = '*Tidak Boleh Kosong';
    } elseif (!preg_match($pattern, $keyword)) {
        $errors['keyword'] = 'Masukkan lokasi dengan alfabet ';
    }
}