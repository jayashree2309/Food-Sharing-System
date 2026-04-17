<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("DELETE FROM food_posts WHERE id=$id");

    header("Location: view-food.php");
}
?>