<?php
include 'conect_php_mysql.php';

$series_id = $_GET['series_id'] ?? 1;

// Ambil data series
$series_sql = "SELECT * FROM series WHERE series_id = ?";
$stmt = $conn->prepare($series_sql);
$stmt->bind_param("i", $series_id);
$stmt->execute();
$series = $stmt->get_result()->fetch_assoc();

// Ambil buku dari series tersebut
$books_sql = "SELECT * FROM books WHERE series_id = ? ORDER BY year_published";
$stmt = $conn->prepare($books_sql);
$stmt->bind_param("i", $series_id);
$stmt->execute();
$books = $stmt->get_result();
?>

<h2>Buku dalam Series: <?= $series['series_description'] ?></h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Judul Buku</th>
        <th>Tahun Terbit</th>
    </tr>
    
    <?php if ($books->num_rows > 0): ?>
        <?php while($book = $books->fetch_assoc()): ?>
        <tr>
            <td><?= $book['book_title'] ?></td>
            <td align="center"><?= $book['year_published'] ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="2">Tidak ada buku dalam series ini.</td>
        </tr>
    <?php endif; ?>
</table>

<a href="series_report.php">← Kembali ke Laporan</a>