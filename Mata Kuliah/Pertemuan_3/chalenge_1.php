<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>cek Nilai !</title>
</head>
<body>
	<form method="post" action="">
		<label for="nilai">Masukan Nilai : </label>
		<input type="number" name="nilai">
		<input type="submit" name="Kirim">
	</form>
	<?php
	if (isset($_POST['nilai'])) {
		$nilai = $_POST['nilai'];
		echo "Nilai : ".$nilai."<br>";

		// Funngsi dari isset yaitu ngecek apakah variable tersebut sudah dibuat, disitu variable nilai dibuat saat inputan di kirim, sedangkan $__POST itu berfungsi untuk mengambil dan menghantarkan isi dari variable tersebut

		if ($nilai > 100 || $nilai < 0) {
			echo "Nilai Tidak Valid";
		} elseif ($nilai >= 80) {
			echo "A";
		} elseif ($nilai >= 75) {
			echo "B+";
		} elseif ($nilai >= 70) {
			echo "B";
		} elseif ($nilai >= 60) {
			echo "C+";
		} elseif ($nilai >= 55) {
			echo "C";
		} elseif ($nilai >= 50) {
			echo "<b style='color:red;'>D+</b>";
		} elseif ($nilai >= 45) {
			echo "<b style='color:red;'>D</b>";
		} else {
			echo "<b style='color:red;'>E</b>";
		}
	}
	?>
</body>
</html>