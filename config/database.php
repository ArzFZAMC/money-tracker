<?php
$conn = new mysqli("localhost", "root", "", "financial_tracker");
if ($conn->connect_error) {
    die("Koneksi gagal");
}
?>