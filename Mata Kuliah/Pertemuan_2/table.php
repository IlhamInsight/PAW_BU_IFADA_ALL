<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>table perkalian</title>
	<style>
		.warna {
			background-color: yellow;
		}
		.blue {
			background-color: blue;
		}
	</style>
</head>
<body>
	<table border="1" cellpadding="10">
	<?php 
		for ($i = 0; $i <= 12; $i++) {
			echo "<tr>";
			for ($j=0; $j <= 12; $j++) { 

				if ($i == 0 && $j == 0) {
					echo "<td></td>";

				} elseif ($i == 0) {
					echo "<td class= 'warna'>".$j."</td>";

				} elseif ($j == 0) {
					echo "<td class='warna'>".$i."</td>";

				} elseif ($i == $j) {
					echo "<td class='blue'>".$i * $j."</td>";

				} else {
					echo "<td>".$i * $j."</td>";
				}
			}
			echo "</tr>";
		}
	 ?>
	 </table>
</body>
</html>