<?php 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$errors = [];

	$username = trim($_POST['username']);
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);
	$address = trim($_POST['address']);
	$umur = $_POST['umur'];
	$state = $_POST['state'];
	$gender = isset($_POST['sex']) ? 'Male' : 'Famale';
	$country = $_POST['country'];
	$vegetarian = isset($_POST['vegetarian']) ? 'Yes' : 'No';

	$usernameRegex = "/^[a-zA-Z_]{3,}$/";
	$emailRegex = "/^[\w\.-]+@[\w\.-]+\.[a-zA-Z]{2,}$/";
	$passwordRegex = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/";

	if (!preg_match($usernameRegex, $username)) {
		$errors[] = "Username tidak valid!.";
	}

	if (!preg_match($emailRegex, $email)) {
		$errors[] = "Email gak VALIDDDD!.";
	}

	if (!preg_match($passwordRegex, $password)) {
		$errors[] = "Password harus ada kombinasi!.";
	}

	if (strlen($address) < 5) {
		$errors[] = "Alamat pendek banget!.";
	}

	if ($state == "-1") {
		$errors[] = "Pilih state!.";
	}

	if ($gender == "") {
		$errors[] = "PIlih gender dulu!.";
	}

	// $umur = $_POST['umur'];

	$umur_baru = date_format('Y');
	if ($umur_baru == 2025) {
		echo $umur_baru;
	} else {
		$errors[] = "Minimal 50th";
	}

	if (!empty($errors)) {
		echo "<h3 style='color:red;'>Form tidak validdd!!!</h3>";
		foreach ($errors as $err) {
			echo "<li>$err</li>";
		}

	} else {
		echo "<h3 style='color:green;'>Data valid!</h3>";
        echo "<p>Username : $username</p>";
        echo "<p>Email : $email</p>";
        echo "<p>Password : $password</p>";
        echo "<p>Address : $address</p>";
        echo "<p>State : $state</p>";
        echo "<p>Gender : $gender</p>";
        echo "<p>Vegetarian : $vegetarian</p>";
        echo "<p>Country : $country</p>";
        echo "<p>umur_baru : $umur_baru </p>";
	}
}

 ?>