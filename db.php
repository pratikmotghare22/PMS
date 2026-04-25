<?php
$conn = new mysqli("localhost", "root", "", "PMS");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>