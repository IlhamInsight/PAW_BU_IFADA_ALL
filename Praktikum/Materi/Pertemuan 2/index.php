<?php 
require_once 'main.php';
// include_once 'mainn.php';
// var_dump($shop);
echo "skript";
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
 	<meta charset="UTF-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 	<title>Document</title>
 </head>
 <body>
 	<table>
 		<tr>
 			<th>Nama</th>
 			<th>Jenis</th>
 		</tr>

 		<?php foreach ($shop as $jenis => $barang): ?>

 			<?php foreach ($barang as $key => $nama_barang): ?>
 				<tr>
 					<?php if ($jenis == "buah"): ?>
	 				<td><?= $nama_barang ?></td>
	 				<td><?php echo "<p style='background-color:red;'>$jenis</p>"; ?></td>
	 			<?php else: ?>
	 				<td><?php echo "<p style='background-color:green;'>$jenis</p>"; ?></td>
 				</tr>

 				<?php endif ?>
 			<?php endforeach ?>
		<?php endforeach ?>
	</table>
 </body>
 </html>