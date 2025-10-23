<?php
$count = 1;
while ($count <= 10) {
	$number = 11 - $count;
	echo "Iteration number : $number<br>";
	$count++;
}

echo "<br>DO WHILE<br><br>";

$count_1 = 10;
do {
	echo "Iteration number : $count_1<br>";
	$count_1--;
} while ($count_1 >= 1)

// kondisi penggunaan for yaitu ketika sudah tau berapa iterasi akan dilakukak
// while jika belum tau berapa iterasinya dan harus tau sto kondisi
// do while minimal jalan satu kali
?>