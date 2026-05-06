<?php
$hostname = 'localhost';
$db   = 'my_database';
$username = 'root';
$password = 'root';
try {
    $pdo = new PDO("mysql:host=$hostname;dbname=$db" , $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
$dsn = "mysql:host=$hostname;dbname=$db;$username=$username;$password=$password";
?>
