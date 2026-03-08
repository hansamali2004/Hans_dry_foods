<?php
include('../config/db.php');

if(isset($_POST['submit'])){

$name=$_POST['name'];
$email=$_POST['email'];
$country=$_POST['country'];
$message=$_POST['message'];

$sql="INSERT INTO export_inquiries(name,email,country,message)
VALUES('$name','$email','$country','$message')";

mysqli_query($conn,$sql);

echo "Inquiry Sent";

}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name"><br>

<input type="email" name="email" placeholder="Email"><br>

<input type="text" name="country" placeholder="Country"><br>

<textarea name="message"></textarea><br>

<button name="submit">Send Inquiry</button>

</form>