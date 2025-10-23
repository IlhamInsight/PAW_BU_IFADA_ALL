<?php
$data = 1;
$batas = 10;
while ($data <= $batas) {
	// echo "Iteration number : $data<br>";

	if ($data % 2 == 0) {
	echo "<b style= 'color:red;'>Iteration number : $data</b><br>";
} else {
	echo "<b>Iteration number : $data</b><br>";
}	

$data+= 3;
}

// // echo $count;
// echo "<br>DO WHILE<br><br>";

// $count_1 = 1;
// do {
// 	echo "Iteration number : $count_1<br>";
// 	$count_1++;
// } while ($count_1 <= 10)
?>