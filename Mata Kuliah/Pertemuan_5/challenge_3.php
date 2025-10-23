<?php 
function number($num, $step, $color) {
	for ($i = $num; $i >= 1; $i -= $step) { 
		if ($i % $step == 0) {
			echo "<p style='color:$color;'>Iteration number ".$i."</p>";
		} else {
			echo "Iteration number ".$i."<br>";
		}
	}
}

number(25, 2, "red");

 ?>