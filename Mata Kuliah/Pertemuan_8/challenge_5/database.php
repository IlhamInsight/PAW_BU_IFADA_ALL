<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "customer_db";

try {
    // Koneksi
    $dbc = new PDO("mysql:host=$hostname;dbname=$database_name;", $username, $password);
    $dbc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $action = isset($_GET['action']) ? $_GET['action'] : '';

    // Add data

    if ($action === 'insert') {
        $first_name = $_GET['first_name'];
        $address = $_GET['address'];

        $sql = "INSERT INTO customer (first_name, address) VALUES (:first_name, :address)";
        $stmt = $dbc->prepare($sql);
        $stmt->bindValue(':first_name', $first_name);
        $stmt->bindValue(':address', $address);

        $stmt->execute();

        echo "Data Customer Ditambahkan.<br>";
        echo "<a href='index.php'>Kembali</a>";

    // Find data

    } elseif ($action === 'select') {
        $customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';

        if ($customer_id === '') {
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

    // Update data

    } elseif ($action === 'update') {
    	$customer_id = $_GET['customer_id'];
    	$first_name = $_GET['first_name'];
        $address = $_GET['address'];

        $sql = "UPDATE customer
        			SET first_name = :first_name, address = :address
        			WHERE customer_id = :customer_id";

        $stmt = $dbc->prepare($sql);
        $stmt->bindValue(':first_name', $first_name);
        $stmt->bindValue(':address', $address);
        $stmt->bindValue(':customer_id', $customer_id);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
        	echo "Data dengan id [$customer_id] berhasil ditambahkan.<br>";
        } else {
        	echo "Data dengan id [$customer_id] tidak ada.<br>";
        }

        echo "<a href='index.php'>Kembali</a>";

    // Delete data

    } elseif ($action === 'delete') {
    	$customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';

    	if ($customer_id === '') {
            echo "Masukkan Customer id data yang akan dihaous.<br>";
            echo "<a href='index.php'>Kembali</a>";
            exit;
        }

    	$sql = "DELETE FROM customer WHERE customer_id = :customer_id";

    	$stmt = $dbc->prepare($sql);
    	$stmt->bindValue(':customer_id', $customer_id);

    	$stmt->execute();

    	if ($stmt->rowCount() > 0) {
    		echo "DAta dengan id [$customer_id] berhasil dihapus.<br>";
    	} else {
    		echo "Tidak ada data dengan id [$customer_id].<br>";
    	}

    	echo "<a href='index.php'>Kembali</a>";

    } else {
        echo "Menu belum ada.";
    }

} catch (PDOException $e) {
    echo "Koneksi / Query error: " . $e->getMessage();
}


 ?>