<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "customer_db";

try {
    $dbc = new PDO("mysql:host=$hostname;dbname=$database_name;", $username, $password);
    $dbc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ATTR_ERRMODE digunakan untuk menangani error
    // ERRMODE_EXCEPTION digunakan untuk melempar error yang bisa ditangkap pakai try catch

    $cust = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';

    if ($cust === '') {
        echo "Masukkan customer_id.";
        exit;
    }

    $sql = "SELECT first_name, address FROM customer WHERE customer_id = $cust";

    // query itu adalah perintah SQL yang kamu kirim ke database untuk meminta atau mengubah data.

    $statement = $dbc->query($sql);

    // Mengambil semua hasil query dari database, dan disimpan di result.

    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    // fetchAll yaitu method yang digunakan untuk mengambil semua barisan query.
    // PDO::FETCH_ASSOC digunakan untuk mengambil data dan hasilnya berupa array asosiatif.

    if ($result) {
        foreach ($result as $row) {
            echo "<h1>{$row['first_name']}</h1>";
            echo "<p>{$row['address']}</p>";
        }
    } else {
        echo "Data customer tidak ditemukan.";
    }
} catch (PDOException $e) {
    echo "Koneksi / Query error: " . $e->getMessage();
}

?>