<?php 

include 'conect_php_mysql.php';

$sql = "SELECT
			b.book_id,
			b.book_title,
			s.series_description,
			b.year_published
		FROM books as b
		INNER JOIN series s ON b.series_id = s.series_id
		ORDER BY s.series_description, b.year_published";

$result = mysqli_query($conn, $sql);

 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
 	<meta charset="UTF-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 	<title>DATABASE BUKU DAN SERIES BUKU</title>
 </head>
 <body>
 	<h2>Data buku dan series</h2>

 	<table border="1" cellpadding="8" cellspacing="0">
 		<tr>
 			<th>book_id</th>
 			<th>book_title</th>
 			<th>series_id</th>
 			<th>year_published</th>
 		</tr>

 		<?php if (mysqli_num_rows($result) > 0):?>
 			<?php while ($row = mysqli_fetch_assoc($result)): ?>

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
 </body>
 </html>

<?php mysqli_close($conn); ?>