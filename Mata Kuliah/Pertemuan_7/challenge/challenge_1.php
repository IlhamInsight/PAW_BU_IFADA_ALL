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
		<input type="number" name="batas" id="batas" value="<?= $_POST['batas']; ?>">
		<input type="submit" value="submit">
	</form>

	<?php
	if (isset($_POST['batas'])) {
		$batas = trim($_POST['batas']);
		$errors = [];

		if (!preg_match('/^(?:[1-9]|1\d|20)$/', $batas)) {
			$errors[] = "Input nilai diatas 0 dibawah 20!!.";
		} else {
			if ($batas % 2 == 1) {
				$errors[] = "Masukkan bilanngan genap";
			} else {
			 	for ($i = 1; $i <= $batas; $i++) { 
				echo "<p>Iteration number $i</p>";
			}
			}

		}	
	}
	foreach ($errors as $key) {
		echo $key;
}
	?>
</body>
</html>