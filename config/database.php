<?php

$host = "mysql";
$dbname = "skillhub_db";
$username = "root";
$password = "root";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";


try {
    $pdo = new PDO($dsn, $user, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Erreur de connexion à la base de données.");

}