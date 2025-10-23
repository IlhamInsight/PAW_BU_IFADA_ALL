<?php
$data = 31;
$batas = 3;
while ($data > $batas) {
	$data -= 3;
	echo "Iteration number : $data<br>";
}

echo "<br>DO WHILE<br><br>";

$data_1 = 28;
do {
	echo "Iteration number : $data_1<br>";
	$data_1 -= 3;
} while ($data_1 >= 1)
?>