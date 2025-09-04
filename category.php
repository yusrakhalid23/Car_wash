<?php
include_once "header.php";
?>

<div class="container section">
<div class="row">
<div class="col-md-12 mb-3">
<h2 class="section-heading">View Product</h2>
</div>

<div class="col-md-12 mb-2">
<div class="card-group">

<?php
$id=$_REQUEST['id'];
$sql="select category.cat_name, product.id, product.pro_title, product.price, discount, product.description, image from product INNER JOIN category ON category.id=product.cat_id where cat_id='$id'";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
?>
<div class="col-lg-3 col-md-4 mb-4">
<a href="product_single.php?id=<?php echo $row['id'];?>">
<div class="card">
<img src="image/<?php echo $row['image'];?>" class="card-img-top" height="200">
<div class="card-body">
<div class="card-title text-dark"><b><?php echo $row['pro_title'];?></b></div>
<div class="card-text text-dark"><i>Rs. <?php echo number_format($row['price']);?></i></div>
<div class="card-text text-success"><?php echo $row['cat_name'];?></div>
</div>
</div>
</a>
</div>
<?php } ?>
</div>
</div>
</div>
</div>
<?php
include_once "footer.php";
?>