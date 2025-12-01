<?php
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../config/db.php');
if(isset($_POST['add'])){
    $name=$_POST['name']; $desc=$_POST['description']; $qty=$_POST['quantity']; $price=$_POST['price'];
    mysqli_query($conn,"INSERT INTO products(name,description,quantity,price) VALUES('$name','$desc','$qty','$price')");
}
$products=mysqli_query($conn,"SELECT * FROM products");
?>
<h2>Products</h2>
<form method="POST" class="mb-3">
<input type="text" name="name" placeholder="Name" required>
<input type="text" name="description" placeholder="Description">
<input type="number" name="quantity" placeholder="Quantity" required>
<input type="number" step="0.01" name="price" placeholder="Price" required>
<button name="add" class="btn btn-success">Add Product</button>
</form>
<table class="table table-bordered">
<tr><th>ID</th><th>Name</th><th>Description</th><th>Qty</th><th>Price</th></tr>
<?php while($p=mysqli_fetch_assoc($products)): ?>
<tr>
<td><?=$p['id']?></td>
<td><?=$p['name']?></td>
<td><?=$p['description']?></td>
<td><?=$p['quantity']?></td>
<td><?=$p['price']?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include(__DIR__.'/../includes/footer.php'); ?>