<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];

$sql = "UPDATE food_posts SET status='taken' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<h3>Food Requested Successfully!</h3>";
}
?>

<br><a href="view-food.php">Back</a>