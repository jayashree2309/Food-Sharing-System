<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Food</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">🍽️ FoodShare</div>
</div>

<div class="container">

<?php
$result = $conn->query("SELECT * FROM food_posts");

while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>";

    // ✅ IMAGE FROM LOCAL FOLDER
    $food = strtolower($row['food_name']);

    if (strpos($food, 'biryani') !== false) {
        $img = "images/biryani.jpg";
    } elseif (strpos($food, 'rice') !== false) {
        $img = "images/rice.jpg";
    } elseif (strpos($food, 'curry') !== false) {
        $img = "images/curry.jpg";
    } elseif (strpos($food, 'dosa') !== false) {
        $img = "images/dosa.jpg";
    } elseif (strpos($food, 'pizza') !== false) {
        $img = "images/pizza.jpg";
    } elseif (strpos($food, 'burger') !== false) {
        $img = "images/burger.jpg";
    } else {
        $img = "images/default.jpg";
    }

    echo "<img src='".$img."' alt='food'>";

    echo "<div class='card-content'>";
    echo "<h3>".$row['food_name']."</h3>";
    echo "<p>🍽 ".$row['quantity']."</p>";
    echo "<p>📍 ".$row['location']."</p>";
    echo "<p>⏰ ".$row['expiry_time']."</p>";

    // ✅ STATUS + BUTTONS
    if ($row['status'] == "available") {
        echo "<p style='color:#28a745; font-weight:bold;'>🟢 Available for Pickup</p>";
        echo "<a class='btn' href='request-food.php?id=".$row['id']."'>Request</a>";
    } else {
        echo "<p style='color:#dc3545; font-weight:bold;'>🔴 Already Taken</p>";
    }

    // ✅ DELETE BUTTON (with confirmation)
    echo "<a class='btn' style='background:#dc3545; margin-top:10px;' 
    onclick='return confirm(\"Are you sure you want to delete this?\")' 
    href='delete-food.php?id=".$row['id']."'>Delete</a>";

    echo "</div></div>";
}
?>

</div>

</body>
</html>