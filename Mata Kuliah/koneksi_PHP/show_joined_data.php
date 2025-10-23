<?php
$sql = "SELECT 
            b.book_id,
            b.book_title, 
            s.series_description,
            b.year_published
        FROM books b
        INNER JOIN series s ON b.series_id = s.series_id
        ORDER BY s.series_description, b.year_published";

$result = mysqli_query($conn, $sql);
?>

<h3>Daftar Buku dan Series</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Judul Buku</th>
        <th>Series</th>
        <th>Tahun Terbit</th>
    </tr>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['book_id'] ?></td>
            <td><?= $row['book_title'] ?></td>
            <td><?= $row['series_description'] ?></td>
            <td><?= $row['year_published'] ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Tidak ada data buku.</td>
        </tr>
    <?php endif; ?>
</table>