<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Hans Dry Foods Products</title>
</head>

<body>

<h2>Our Products</h2>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<div style="border:1px solid #ccc; padding:10px; width:250px; margin:10px;">

<img src="images/<?php echo $row['image']; ?>" width="200">

<h3><?php echo $row['name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<p>Price: $<?php echo $row['price']; ?></p>

<a href="https://wa.me/94700000000?text=I want to order <?php echo $row['name']; ?>">
Order via WhatsApp
</a>

</div>

<?php
}
?>

</body>
</html>