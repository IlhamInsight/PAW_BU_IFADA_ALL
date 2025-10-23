<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "customer_db";

$dbc = new PDO("mysql:host=$hostname;dbname=$database_name", $username, $password);

$cust = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';

if ($cust === '') {
    echo "Masukkan customer_id.";
    exit;
}

$sql = ("SELECT first_name, address FROM customer WHERE customer_id = $cust");
$statement = $dbc->prepare($sql);
$statement->bindValue(':customer_id', $_GET['customer_id']);
$statement->execute();

foreach ($statement as $row) {
    echo "<h1>{$row['first_name']}</h1>";
    echo "<p>{$row['address']}</p>";
}

 ?>