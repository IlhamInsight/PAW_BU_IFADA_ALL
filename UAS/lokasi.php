<?php
	require_once 'database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>24-187_Muhammad_Ilham</title>
	<link rel="stylesheet" href="style.css">
	<style>
		.form {
			margin: 0 auto;
		}
		table {
			margin: 0 auto;
		}

		th, td {
			padding: 10px;
		}
	</style>
</head>	
<body>
	<div class="form">
	<form class="search-form" method="GET" action="">
		<?php
		$errors = [];
		validate_lokasi($errors, $_GET['keyword']);
	?>
        <input type="text" name="keyword" placeholder="Cari lokasi..." aria-label="Cari lokasi">
        
        <button type="submit">Cari</button><br><br>
        <span><?=$errors['keyword']??'' ?></span>
    </form>
    </div>

    <?php 
		$lokasi = get_lokasi_by_search(DBH, $_GET['keyword']);
	?>
	<br>
	<table border="1">
		
		<tr>
			<th>Lokasi</th>
			<th>nama Zona</th>
		<th>Jumlah field</th>
		</tr>
		
		<?php
			foreach ($lokasi as $hasil_lokasi):
		?>
		<tr>
			
			<td>
				<?= htmlspecialchars($hasil_lokasi['lokasiRegion']); ?>
			</td>
			<td>
				<?= htmlspecialchars($hasil_lokasi['namaZone']); ?>
			</td>
			<td>
				<?= htmlspecialchars($hasil_lokasi['jumlahField']); ?>
			</td>
			
		</tr>
		<?php
				endforeach;
			?>
	</table>
</body>
</html>