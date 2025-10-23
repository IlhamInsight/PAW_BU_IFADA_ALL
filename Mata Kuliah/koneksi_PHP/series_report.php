<?php
include 'conect_php_mysql.php';

// Query: Hitung jumlah buku per series
$sql = "SELECT 
            s.series_id,
            s.series_description,
            COUNT(b.book_id) as total_books,
            MIN(b.year_published) as first_year,
            MAX(b.year_published) as last_year
        FROM series s
        LEFT JOIN books b ON s.series_id = b.series_id
        GROUP BY s.series_id, s.series_description
        ORDER BY total_books DESC";

$result = mysqli_query($conn, $sql);
?>

<h2>Laporan Series dan Jumlah Buku</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Series</th>
        <th>Jumlah Buku</th>
        <th>Tahun Pertama</th>
        <th>Tahun Terakhir</th>
        <th>Detail Buku</th>
    </tr>
    
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['series_description'] ?></td>
        <td align="center"><?= $row['total_books'] ?></td>
        <td align="center"><?= $row['first_year'] ?: '-' ?></td>
        <td align="center"><?= $row['last_year'] ?: '-' ?></td>
        <td>
            <a href="series_detail.php?series_id=<?= $row['series_id'] ?>">
                Lihat Buku
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>