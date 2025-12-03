<?php
$conn = new mysqli("localhost", "root", "", "librairie_db");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>