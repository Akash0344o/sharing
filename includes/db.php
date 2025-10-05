<?php
$host = "localhost";
$db   = "bpf";
$user = "root";
$pass = "";

try {
    $db = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
