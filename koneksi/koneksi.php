<?php
session_start();

$host = "localhost";
$db   = "stepup";
$user = "root";
$pass = "";

$conn = new mysqli('localhost', 'root', '', 'stepup', 3306);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
