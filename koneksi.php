
<?php
// definisikan base URL untuk digunakan di seluruh HALAMAN
$base_url = $base_url = "http://latihan-13.test";

$host     = "127.0.0.1";
$db       = "db_apotek";
$user     = "root";
$pass     = "";
$charset  = "utf8mb4";
$port     = "3306";

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("koneksi database PDO gagal: " . $e->getMessage());
}
?>
