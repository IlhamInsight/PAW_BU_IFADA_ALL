<?php
	// $person = array("nama" => "Ilham",
	// 	"usia" => 20,
	// 	"pelajar" => True);

	$person = [
		"nama" => "Ilham",
		"usia" => 20,
		"pelajar" => True
	];

	echo $person["usia"] . "\t{Awal}<br>" ;

	$person["usia"] = 44;
	$person["hobi"] = "Bercanda<br>";

	echo $person["hobi"];
	echo $person["usia"] . "\t{After}<br>" ;

	// echo $person["dob"];

	if (array_key_exists("dob", $person)) {
		// echo $person["dob"];
	} else {
		echo "key tidak ada didalam array!<br>";
	}

	$person["dob"] = 3.11;

	if (array_key_exists("dob", $person)) {
		echo $person["dob"];
	}

	print("<br>=================================<br>");

	$data_array = array(36, 19, 27, 9, 10, 10, -89);

	$data_array[99] = 3;
	echo $data_array[99] . "<br>";
	// echo $data_array[7];


	for ($j = 0; $j < 10; $j++ ) {
		echo $j;
	}

	$warna = "red";
	if ($warna == "green") {
		$warna = "hijau";
	} elseif ($warna == "blue") {
		$warna = "biru";
	} else {
		$warna = "merah";
	}

	echo "<br>" . $warna . "<br>";

	$color = "red";
	switch ($color) {
		case "green":
			$color = "hijau";
			// break;

		case "red":
			$color = "merah";
			// break;

		case "blue":
			$color = "biru";
			// break;

		default:
			$color = "gak ada";
			// echo "warna tidak ada<br>";
	}

	echo $color;

?>