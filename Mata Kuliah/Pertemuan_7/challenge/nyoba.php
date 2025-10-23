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
		<input type="text" name="batas" id="batas">
		<input type="submit" value="submit">
	</form>

	<?php
	if (isset($_POST['batas'])) {
		$batas = trim($_POST['batas']);

		// validasi pakai regex
		if (!preg_match('/^(?:[1-9]|1\d|20)$/', $batas)) {
			echo "<p style='color:red;'>Input harus bilangan asli antara 1 sampai 20.</p>";
		} else {
			for ($i = 1; $i <= (int)$batas; $i++) {
				echo "<p>Iteration number $i</p>";
			}
		}
	}
	?>
</body>
</html>
