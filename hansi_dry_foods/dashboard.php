<?php
session_start();
include('../config/db.php');

$total_products = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM products"));
$total_orders = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
$total_inquiries = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM export_inquiries"));
?>

<h1>Hans Dry Foods Admin Dashboard</h1>

<div>

<h3>Total Products: <?php echo $total_products; ?></h3>

<h3>Total Orders: <?php echo $total_orders; ?></h3>

<h3>Export Requests: <?php echo $total_inquiries; ?></h3>

</div>

<a href="products/list.php">Manage Products</a>
<br>
<a href="orders/orders.php">Orders</a>
<br>
<a href="inquiries/export_requests.php">Export Inquiries</a>