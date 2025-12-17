<?php

$host = "localhost";
$dbname = "school_db";
$user = "root";
$pass = "";

try {
    $dsn = "mysql:host=$host;dbname=$dbname";

    $pdo = new PDO($dsn, $user, $pass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Database connected successfully";
}
catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>
