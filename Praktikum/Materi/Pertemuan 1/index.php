<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<?php 
	// $nama = 'Muhammad Ilham';
	// define("UMUR", 100);
	// const ALAMAT = "Blora City";

	// echo "<p>$nama</p>";
	// echo UMUR . "<br>";
	// echo ALAMAT . "<br>";
	// echo "<hr>";

	//  // Tipe Data

	//  $string = "Lum";
	//  $umur = 90;
	//  $bool = True;
	//  $pi = 3.12;
	//  $array = array('string', 10, $pi);
	//  $null = null;

	//  var_dump($string);

	// $nama = 'Ilham';

	// echo ($nama == "Ilham") ? 'True' : 'False';

	// ARITMATIKA
	// const A = 10;
	// const B = 20;
	// const C = "10";

	// // echo A + B;

	// echo "Banding_1 : ".(A == C) . "<br>";
	// echo "Banding_2 : ".(A === C);

	// $string = "Jilumm";
	// $len_str = strlen($string);
	// $str_up = strtoupper($string);
	// $str_low = strtolower($string);
	// $str_replace = str_replace('J', '', $string);

	// echo($string)."<br>";
	// echo($len_str)."<br>";
	// echo($str_up)."<br>";
	// echo($str_low)."<br>";
	// echo($str_replace)."<br>";

	function add($a, $b) {
		$value = "Perkenalkan nama saya :  $a  <br> umur :  $b <br>";
		return $value;
	  }
	  echo add('Ilham', 100);


	// date_default_timezone_set("Asia/Jakarta");
	  $real_time = mktime(date("H")+5, date("i"), date("s"), date("m"), date("d"), date("Y"));
	echo date("d F Y");
	echo "<br>";

	echo date("H:i:s");



	  ?>
	
</body>
</html>