<?php
include_once "header.php";
?>
<div class="container-fluid">
<div class="row">
<?php
include_once "navbar.php";
?>
<div class="col-10 data-container">
<div class="row">
<div class="col-5 my-5">
<div class="card">
<div class="card-header">
Update Product
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select product.id, cat_name, cat_id, pro_title, company, price, available, image, actual_stock, available, description from product INNER JOIN category on category.id=product.cat_id where product.id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post" enctype="multipart/form-data">
<label>Title</label>
<input type="text" name="title" value="<?php echo $row['pro_title'];?>" class="form-control mb-2">
<label>Category</label>
<select name="category" id="category" class="form-control mb-2">
<option value="<?php echo $row['cat_id'];?>"><?php echo $row['cat_name'];?></option>
<?php
$sql1="select * from category where id!='".$row['cat_id']."'";
$result1=mysqli_query($con,$sql1);
while($row1=mysqli_fetch_array($result1)){
?>
<option value="<?php echo $row1['id'];?>"><?php echo $row1['cat_name'];?></option>
<?php } ?>
</select>
<label>Company</label>
<input type="text" name="company" value="<?php echo $row['company'];?>" class="form-control mb-2">
<label>Price</label>
<input type="number" name="price" value="<?php echo $row['price'];?>" class="form-control mb-2">
<label>Actual Stock</label>
<input type="number" name="actual_stock" value="<?php echo $row['actual_stock'];?>" class="form-control mb-2">
<label>Image</label>
<input type="file" name="img" class="form-control mb-1">
<img src="../image/<?php echo $row['image'];?>" height="60" width="80"><br>
<label>Description</label>
<textarea name="description" rows="5" class="form-control mb-3"><?php echo $row['description'];?></textarea>
<button type="submit" name="submit" class="btn btn-info mt-3">Update</button>
</form>
</div>
</div>
</div>



</div>

</div>
</div>
</div>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$title=$_POST['title'];
	$company=$_POST['company'];
	$category=$_POST['category'];
	$price=$_POST['price'];
	$actual_stock=$_POST['actual_stock'];
	$description=$_POST['description'];
	if($actual_stock>=$row['actual_stock']){
		$a=$actual_stock-$row['actual_stock'];
		$available=$row['available']+$a;
	}
	else{
		$a=$row['actual_stock']-$actual_stock;
		$available=$row['available']-$a;	
	}
	if(!empty($_FILES['img']['name']))
	{
		move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
		$img=$_FILES['img']['name'];
	}
	else{
		$img=$row['image'];
	}
	$sql="update product set cat_id='$category', company='$company', pro_title='$title', price='$price', actual_stock='$actual_stock', available='$available', image='$img', description='$description' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='product.php'
		alert('Product Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='product.php'
		alert('Sorry try again later')</script>";
	}
}
?>