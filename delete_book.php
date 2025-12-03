<?php
session_start(); include 'config.php';
if (!($_SESSION['is_admin'] ?? 0)) exit();
$id = $_GET['id'];
$conn->query("DELETE FROM books WHERE id=$id");
header("Location: admin.php");
?>