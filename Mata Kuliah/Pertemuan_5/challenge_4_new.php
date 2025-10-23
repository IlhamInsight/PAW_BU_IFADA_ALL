<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kalender Masehi</title>
</head>
<body>
	<?php
	function Kalender($tahun = null, $bulan = null) {
	    if ($tahun === null) $tahun = date('Y');
	    if ($bulan === null) $bulan = date('n');
	    $hari_ini = date('j');

	    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
	    $start_hari  = date('N', strtotime("$tahun-$bulan-01"));
	    $nama_bulan  = date('F', strtotime("$tahun-$bulan-01"));

	    echo "<table border='1' cellpadding='15' cellspacing='2'>";
	    echo "<tr><th colspan='7'>$hari_ini $nama_bulan $tahun</th></tr>";
	    echo "<tr>
	            <th>Sun</th>
	            <th>Mon</th>
	            <th>Tue</th>
	            <th>Wed</th>
	            <th>Thu</th>
	            <th>Fri</th>
	            <th>Sat</th>
	          </tr>";

	    echo "<tr>";
	    $hari_kosong = $start_hari % 7;

	    for ($i = 0; $i < $hari_kosong; $i++) {
	        echo "<td></td>";
	    }

	    for ($h = 1; $h <= $jumlah_hari; $h++) {
	        if ($h == $hari_ini && $bulan == date('n') && $tahun == date('Y')) {
	            echo "<td style='background:yellow;'>$h</td>";
	        } else {
	            echo "<td>$h</td>";
	        }

	        $posisi = ($h + $hari_kosong) % 7;
	        if ($posisi == 0) {
	            echo "</tr><tr>";
	        }
	    }

	    $sisa = (7 - (($jumlah_hari + $hari_kosong) % 7)) % 7;
	    for ($i = 0; $i < $sisa; $i++) {
	        echo "<td></td>";
	    }

	    echo "</tr>";
	    echo "</table>";
	}

	Kalender();
	?>
</body>
</html>