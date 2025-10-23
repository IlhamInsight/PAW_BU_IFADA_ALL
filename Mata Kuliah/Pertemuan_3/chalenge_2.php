<?php
$batas = 20;
$interval = $batas/10;
for ($i = $batas; $i > $interval; $i-= $interval) { 
	echo "Iteration Number " . $i . "<br>"; // komponen for (inisialisasi, kondisi, decrement)
}
?>