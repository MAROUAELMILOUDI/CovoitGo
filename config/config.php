<?php
$conn = new mysqli("db", "root", "MySQL54321", "covoitgo_db", 3306);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>