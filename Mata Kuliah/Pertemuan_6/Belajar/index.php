<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Challenge 2</title>
</head>
<body>
	<form action="" method="post">
		<label for="batas">Batas jumlah deret angka : </label>
		<input type="number" name="batas" id="batas">
		<input type="submit" value="submit">
	</form>

	<?php
	if (isset($_POST['batas'])) {
		$batas = (int) $_POST['batas'];

		$step = $batas / 10;
		$start = 1 * $step;

		for ($i = 1; $i <= 10; $i++) { 
			echo "<p>Iteration number  $start</p>";
			$start += $step;
		}
	}
	?>
</body>
</html>