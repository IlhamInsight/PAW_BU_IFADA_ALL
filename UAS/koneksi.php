<?php
// koneksi databse
define("HOST", "localhost");
define("USER", "root");
define("PASS", "");
define("DBNAME", "plant");

const DSN = "mysql:host=" . HOST . ";dbname=" . DBNAME;

const OPTIONS = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    define("DBH", new PDO(DSN, USER, PASS, OPTIONS));
} catch (PDOException $err) {
    echo "Koneksi Gagal: " . $err->getMessage();
    die();
}
