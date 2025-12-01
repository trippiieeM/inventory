<?php
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../config/db.php');
$products=mysqli_query($conn,"SELECT * FROM products");
if(isset($_POST['sell'])){
    $pid=$_POST['product_id']; $qty=$_POST['quantity'];
    $prod=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$pid'"));
    $total=$qty*$prod['price'];
    mysqli_query($conn,"INSERT INTO sales(product_id,quantity,total) VALUES('$pid','$qty','$total')");
    mysqli_query($conn,"UPDATE products SET quantity=quantity-$qty WHERE id='$pid'");
}
$sales=mysqli_query($conn,"SELECT s.*,p.name FROM sales s JOIN products p ON s.product_id=p.id ORDER BY s.sale_date DESC");
?>
<h2>Sales</h2>
<form method="POST" class="mb-3">
<select name="product_id" required>
<option value=''>Select product</option>
<?php while($p=mysqli_fetch_assoc($products)): ?>
<option value="<?=$p['id']?>"><?=$p['name']?> (<?=$p['quantity']?> in stock)</option>
<?php endwhile; ?>
</select>
<input type="number" name="quantity" placeholder="Quantity" required>
<button name="sell" class="btn btn-primary">Sell</button>
</form>
<table class="table table-bordered">
<tr><th>ID</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php while($s=mysqli_fetch_assoc($sales)): ?>
<tr>
<td><?=$s['id']?></td>
<td><?=$s['name']?></td>
<td><?=$s['quantity']?></td>
<td><?=$s['total']?></td>
<td><?=$s['sale_date']?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include(__DIR__.'/../includes/footer.php'); ?>