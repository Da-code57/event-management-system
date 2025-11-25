<?php
// db.php - PDO connection
error_reporting(E_ALL);
ini_set('display_errors', 1);


$host = '127.0.0.1';
$db   = 'event_system';
$user = 'root';
$pass = ''; // change if you have a password
$charset = 'utf8mb4';


// Create connection
$dbname = "event_system";
$conn = mysqli_connect($host, $user, $pass, $dbname);



$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    //echo "PDO Cnnected";
} catch (PDOException $e) {
    die("PDO Connection failed: " . $e->getMessage());
}
?>
