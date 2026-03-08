<?php

include("../db.php");

$name=$_POST['name'];
$price=$_POST['price'];
$description=$_POST['description'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../images/".$image);

mysqli_query($conn,"INSERT INTO products(name,price,image,description)
VALUES('$name','$price','$image','$description')");

echo "Product Added Successfully";

?>