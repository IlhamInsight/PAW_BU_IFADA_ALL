<?php 

$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'bookstore';

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
	die("Koneksi gagal: ". mysqli_connect_error());
}

echo 'Koneksi database berhasil';

 ?>