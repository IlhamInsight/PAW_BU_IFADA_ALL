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
		<select name="warna" id="warna">
			<option value="inc">increment</option>
			<option value="dec">decrement</option>
		</select>
		<input type="submit" value="submit">
	</form>

	<?php
	if (isset($_POST['batas']) && isset($_POST['warna'])) {
		$batas = (int) $_POST['batas'];
		$warna = $_POST['warna'];

		if ($warna == "inc") {
			for ($i = 1; $i <= $batas; $i++) { 
			echo "<p>Iteration number $i</p>";
		}
		} else {
			for ($i = $batas; $i <= 10; $i--) { 
			echo "<p>Iteration number $i</p>";
		}	
	}
}
	?>
</body>
</html>