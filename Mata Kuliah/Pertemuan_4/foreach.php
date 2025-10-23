<?php
$mylist_1 = [36, 19, 27, 9, 10, 10, -89];

foreach ($mylist_1 as $listn) {
	echo "$listn<br>";
}

echo "<======Batas======>";

$mylist_2 = [5 => 'Ilham', 2 => 'putri', 'akhir' => 'citra'];

foreach ($mylist_2 as $key => $value) {
	echo "<p>Posisi : $key, Atlit : $value</p>";
}

// bedanya foreach dengan loop lain yaitu kalau foreach dikhususkan untuk array, loop lain juga bisa tetapi resiko out of range itu ada beda denga foreach tidak akan out of range
?>