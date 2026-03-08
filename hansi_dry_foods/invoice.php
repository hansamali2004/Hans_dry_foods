<?php

include('../../config/db.php');

$id = $_GET['id'];

$order = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM orders WHERE id=$id")
);

?>

<h2>Hans Dry Foods Invoice</h2>

Customer: <?php echo $order['customer_name']; ?>

<br>

Phone: <?php echo $order['phone']; ?>

<br>

Total: $<?php echo $order['total']; ?>