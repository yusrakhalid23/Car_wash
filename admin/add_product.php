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
Add Product
</div>
<div class="card-body">
<form method="post" enctype="multipart/form-data">
<label>Title</label>
<input type="text" name="title" class="form-control mb-2">
<label>Category</label>
<select name="category" id="category" class="form-control mb-2">
<option value="">- Select -</option>
<?php
$sql="select * from category";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
?>
<option value="<?php echo $row['id'];?>"><?php echo $row['cat_name'];?></option>
<?php } ?>
</select>
<label>Company</label>
<input type="text" name="company" class="form-control mb-2">
<label>Price</label>
<input type="number" name="price" class="form-control mb-2">
<label>Actual Stock</label>
<input type="number" name="actual_stock" class="form-control mb-2">
<label>Image</label>
<input type="file" name="img" class="form-control mb-2">
<label>Description</label>
<textarea name="description" rows="5" class="form-control mb-2"></textarea>
<button type="submit" name="submit" class="btn btn-info mt-3">Save</button>
<button type="reset" class="btn btn-light mt-3 ml-2">Cancel</button>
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
	$description=$_POST['description'];
	$actual_stock=$_POST['actual_stock'];
	move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
	$img=$_FILES['img']['name'];
	$sql="insert into product values('','$category','$title','$company','$price','$discount','$actual_stock','$actual_stock','$img','$description')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='product.php'
		alert('Product Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='product.php'
		alert('Sorry try again later')</script>";
	}
}
?>