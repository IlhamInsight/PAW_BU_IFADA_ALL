<?php 
function number($stop, $step) {
	$i = 1;

	while ($i < $stop) {
		echo "Iteration number " .$i. "<br>";

		$i += $step;
	}
}

number(10, 2);

 ?>