<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food = $_POST['food_name'];
    $qty = $_POST['quantity'];
    $loc = $_POST['location'];
    $exp = $_POST['expiry_time'];

    $conn->query("INSERT INTO food_posts (food_name, quantity, location, expiry_time)
    VALUES ('$food', '$qty', '$loc', '$exp')");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Post Food</div>
</div>

<div class="form-container">
<form method="POST">
    <input type="text" name="food_name" placeholder="Food Name" required>
    <input type="text" name="quantity" placeholder="Quantity" required>
    <input type="text" name="location" placeholder="Location" required>
    <input type="text" name="expiry_time" placeholder="Expiry Time" required>
    <button class="btn" type="submit">Post Food</button>
</form>
</div>

</body>
</html>