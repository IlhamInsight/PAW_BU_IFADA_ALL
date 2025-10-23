<?php 
function foo($a) {
	$a[1] = 0;
 }

 function bar(&$a) {
 	$a[1] = 0;
 }

 $x = [1, 2, 3];

 foo($x);
 echo $x[1];

 bar($x);
 echo $x[1];
 ?>