<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "customer_db";

try {
    $dbc = new PDO("mysql:host=$hostname;dbname=$database_name;", $username, $password);
    $dbc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cust = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';

    if ($cust === '') {
        echo "Masukkan Customer id.";
        exit;
    }

    $sql = ("SELECT first_name, address FROM customer WHERE customer_id = :customer_id");
    $stmt = $dbc->prepare($sql);
    $stmt->bindValue(':customer_id', $_GET['customer_id']);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($result) {
        foreach ($result as $row) {
            echo "<h1>{$row['first_name']}</h1>";
            echo "<p>{$row['address']}</p>";        }
    } else {
        echo "Data customer tidak ditemukan.";
    }

} catch (PDOException $e) {
    echo "Koneksi / Query error: " . $e->getMessage();
}


 ?>