<?php 
$list_buah = ['Apel', 'Jeruk', 'Pisang'];

echo "<h1>Daftar Buah : </h1>";

if (count($list_buah) % 2 == 0) {
	echo "<ol>";
	foreach ($list_buah as $buah) {
		echo "<li>$buah</li>";
	}
	echo "</ol>";
} else {
	echo "<ol style='color:red;'>";
	foreach ($list_buah as $buah) {
		echo "<li>$buah</li>";
	}
	echo "</ol>";
}	
 ?>
