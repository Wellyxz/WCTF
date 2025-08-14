<?php
// db_config.php
$servername = "localhost";
$db_username = "root"; // Ganti dengan username MySQL Anda
$db_password = ""; // Ganti dengan password MySQL Anda
$dbname = "ctf_project"; // Ganti dengan nama database Anda

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $db_username, $db_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>