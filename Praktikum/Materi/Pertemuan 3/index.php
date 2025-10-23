<?php 
require_once 'fungsi.php';

if (isset($_POST['submit'])) {
	$nama = $_POST['nama'];
	$umur = $_POST['umur'];

	$errors = [];
	valNama($nama, $errors);

	valNama($umur, $errors);

	// var_dump($errors);
	if (!$errors) {
		die;
	} 

}

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pertemuan 2</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="form-container">
		<h1>Form Sederhana</h1>
		<form action="" method="POST">
			<fieldset>
				<?php if (isset($_POST['submit']) && count($errors) == 0):?>
					<h1>Form Berhasil dikirim</h1>
				<?php else: ?>
					<?php require 'form.php' ?>
				<?php endif; ?>
			</fieldset>
		</form>
	</div>
</body>
</html>