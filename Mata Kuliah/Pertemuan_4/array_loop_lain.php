<?php 
echo "<u>akses array menggunakan for!!!</u>";
$buah = ['apel', 'jeruk', 'mangga', 'anggur'];

echo "<h1>Daftar Buah :</h1>";
echo "<ul>";
for ($i = 0; $i < count($buah); $i++) {
	echo "<li>$buah[$i]</li>";
}
echo "</ul>";

//===============================================//

echo "<u>akses array menggunakan while!!!</u>";
echo "<h1 style='color: blue;'>Daftar Buah :</h1>";
echo "<ol type='a'>";

$ind = 0;
while ($ind < count($buah)) {
	echo "<li>$buah[$ind]</li>";
	$ind++;
}
echo "</ol>";

//===============================================//

echo "<u>akses array menggunakan do while!!!</u>";
echo "<h1 style='color: blue; text-decoration: underline;'>Daftar Buah :</h1>";
echo "<ol>";

$p = 0;
do {
	echo "<li>$buah[$p]</li>";
	$p++;
} while ($p < count($buah));

echo "</ol>";
 ?>