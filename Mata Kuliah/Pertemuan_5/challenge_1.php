<?php
function number($start, $stop) {
	if ($start > $stop) {
		for ($i = $start; $i > 0; $i -= $stop) {
		echo "<p>Iteration number ".$i."</p>";
	}
	} elseif ($start < $stop) {
		for ($i = $start; $i < 0; $i += $stop) {
		echo "<p>Iteration number ".$i."</p>";
	}
	
	}
}

number(1, 10);
?>