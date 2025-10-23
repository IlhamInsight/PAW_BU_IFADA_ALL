<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Challenge 3</title>
</head>
<body>
	<form action="" method="post">
		<label for="nilai_tinggi">nilai_tinggi : </label>
		<input type="number" name="nilai_tinggi" id="nilai_tinggi">
		<label for="number">Pangkat : </label>
		<input type="number" name="pangkat" id="pangkat">
		<input type="submit" value="submit">
	</form>

	<?php
	if (isset($_POST['nilai_tinggi']) && isset($_POST['pangkat'])) {
		$nilai_tinggi = (int) $_POST['nilai_tinggi'];
		$pangkat = (int) $_POST['pangkat'];

		for ($j = $nilai_tinggi; $j  < $nilai_tinggi ; $j += $nilai_tinggi) { 
			$nilai = $pangkat * $nilai_tinggi[j];
			for ($i = 1; $i <= $nilai_tinggi; $i += $nilai) { 
				echo "<p>Iteration number $i</p>";
				break;
			}
		}

		// $step = $nilai_tinggi ** $pangkat;
	}
	?>
</body>
</html>