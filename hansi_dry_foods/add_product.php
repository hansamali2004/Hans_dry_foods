<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
</head>

<body>

<h2>Add Product</h2>

<form action="insert_product.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name"><br><br>

<input type="text" name="price" placeholder="Price"><br><br>

<input type="file" name="image"><br><br>

<textarea name="description" placeholder="Description"></textarea><br><br>

<button type="submit">Add Product</button>

</form>

</body>
</html>