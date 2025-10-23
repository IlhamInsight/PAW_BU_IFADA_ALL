<?php
$start = 30;
$stop = 1;
$step = ($stop * 10) - ($stop - 1);
for ($i = $start; $i >= $stop; $i -= $step) { 
	echo "Iteration Number" . $i . "<br>";
}
?>