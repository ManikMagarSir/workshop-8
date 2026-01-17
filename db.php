<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$servername", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $dbname = "school_db";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    
    $pdo->exec("USE `$dbname`");

    $sql = "CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        title VARCHAR(100) NOT NULL,
        skills TEXT NOT NULL
    )";
    $pdo->exec($sql);

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>