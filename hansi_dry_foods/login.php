<?php
session_start();
include('../config/db.php');

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$_SESSION['admin']=$username;
header("Location: dashboard.php");

}else{
echo "Invalid Login";
}

}
?>

<form method="POST">

<h2>Admin Login</h2>

<input type="text" name="username" placeholder="Username"><br><br>

<input type="password" name="password" placeholder="Password"><br><br>

<button name="login">Login</button>

</form>