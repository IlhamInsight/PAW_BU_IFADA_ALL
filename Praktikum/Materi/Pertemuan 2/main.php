<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kondisi</title>
	<style>
		table, th, td {
			border: solid black 2px;
			text-align: center;
		}
	</style>
</head>
<body>
	<?php 
	$nilai = 10;
	?>
	<?php for ($angka = $nilai; $angka >= 1; $angka--): ?>

	 <table>
	 	<tr>
	 		<th>Angka</th>
	 	</tr>
	 	<tr>
	 		<?php if ($angka % 2 == 0): ?>
	 		<td style="background-color:red; "><?php echo $angka; ?></td>
	 	</tr>
	 	<tr>
	 		<?php else: ?>
	 		<td style="background-color:pink;"><?php echo $angka; ?></td>
	 	</tr>
	 <?php endif ?>
	 </table>

	<?php endfor ?>

	 <hr>

	 <?php 
	 $hari = "Jum'at";

	 switch ($hari) {
	 	case 'Senin':
	 		echo "senin";
	 		break;

	 	case "Jum'at":
	 		echo "Jumat";
	 		break;
	 	
	 	default:
	 		break;
	 }

	  ?>


	  <hr>

	  <?php 
	  $shop = [
	  	'buah' => ['anggur', 'heruk', 'naga'],
	  	'sayur' => ['theron', 'eortek', 'alpukat']
	  ];

	   ?>
</body>
</html>