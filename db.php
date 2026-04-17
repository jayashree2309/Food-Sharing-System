<?php
$conn = new mysqli("localhost", "root", "", "food_sharing");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>