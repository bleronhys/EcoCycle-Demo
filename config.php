<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "seeu-hack";

try {
    $connect = new PDO("mysql:host=$server;dbname=$dbname", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

