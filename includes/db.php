<?php
// Database connection using PDO
$host = "sql111.infinityfree.com";
$dbname = "if0_43577440_lens";
$user = "if0_43577440";
$pass = "lv1K3BDEB1q1";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Could not connect to the database. Did you import database.sql and start MySQL in XAMPP?");
}
