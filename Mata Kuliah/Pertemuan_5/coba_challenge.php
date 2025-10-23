<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kalender</title>
</head>
<body>

	<form method="post">
		<label for="timezone" style="font-weight: bold; font-size: 1.5rem;">Pilih Timezone :</label>
		<select name="timezone" id="timezone">
			<option value="Asia/Jakarta">Asia/Jakarta</option>
			<option value="Asia/Singapore">Asia/Singapore</option>
			<option value="Asia/Tokyo">Asia/Tokyo</option>
			<option value="Europe/London">Eourope/London</option>
			<option value="America/New_York">America/New_york</option>
		</select>
		<button type="submit" style="margin: 2rem; border-radius: 10px;">Set Timezone</button>
	</form>
	<?php 

	function Kalender($tahun, $bulan, $tanggal) {
		$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun); 
		// jadi fungsi cal_days_in_month disini untuk menhitung hari dengan parameter CAL_GREGORIAN atau masehi yang digunakan sehari hari, bulan, dan tahun, semisal itu bulan tak ganti dengan angka 2(februari) dan tahunya 2024 maka jumlah harinya yaitu 29 karena tahun kabisat

		$start_hari = date('N', strtotime("$tahun-$bulan-01"));
		// Format 'N' berfungsi mengambil nilai hari, semisal 1 = senin, 2 = selasa, ....
		$nama_bulan = date('F', strtotime("$tahun-$bulan-01"));
		// Format 'F' berfungsi untuk mengambil nama bulan lengkap

		echo "<table border='1' cellpadding='10' cellspacing='2'>
			<tr>
				<th colspan='7' style='background:green;'>$tanggal $nama_bulan $tahun</th>	
			</tr>

			<tr>
				<th>Sunday</th>
				<th>Monday</th>
				<th>Tuesday</th>
				<th>Wednesday</th>
				<th>Thursday</th>
				<th>Friday</th>
				<th>Saturday</th>
			</tr>";

			echo "<tr>";
				$hari_kosong = $start_hari % 7;
				for ($i = 0; $i < $hari_kosong ; $i ++) { 
					echo "<td></td>";
				}

				for ($hari = 1; $hari <= $jumlah_hari; $hari++) { 
					if ($hari == $tanggal) {
						echo "<td style='background:yellow;'>$hari</td>";
					} else {
						echo "<td>$hari</td>";
					}

					$posisi = ($hari + $hari_kosong) % 7;

					if ($posisi == 0) {
						echo "<tr></tr>";
					}
				}

				$sisa = (7 - (($jumlah_hari + $hari_kosong) % 7)) % 7;
				for ($i = 0; $i < $sisa; $i++) { 
					echo "<td></td>";
				}

			echo "</tr>
		</table>";

		// echo $tanggal, $nama_bulan, $tahun;

}

// argument

	if (isset($_POST['timezone'])) {
		$timezone =$_POST['timezone'];
		if (in_array($timezone, timezone_identifiers_list())) {
			date_default_timezone_set($timezone);
		} else {
			date_default_timezone_set("Asia/Jakarta");
		}
	}

	// date_default_timezone_set("Asia/Jakarta"); // ini berfungsi untuk menyesuaikan kalender wib
	$tahun = date('Y'); // untuk mengambil tahun
	$bulan = date('n'); // untuk mengambil bulan dalam bentuk angka
	$hari_ini = date('j'); // untuk mengambil sekarang tanggal berapa

	Kalender($tahun, $bulan, $hari_ini);

?>
</body>
</html>