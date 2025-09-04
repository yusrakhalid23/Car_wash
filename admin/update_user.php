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
<div class="col-6 my-5">
<div class="card">
<div class="card-header">
Update User
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from user where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post">
<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name'];?>" required class="form-control mb-3">
<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email'];?>" required class="form-control mb-3">
<label>Contact</label>
<input type="text" name="contact" value="<?php echo $row['contact'];?>" required class="form-control mb-3">
<label>City</label>
<input type="text" name="city" value="<?php echo $row['city'];?>" class="form-control mb-3" required>
<label>Address</label>
<input type="text" name="address" value="<?php echo $row['address'];?>" required class="form-control mb-3">
<label>Password</label>
<input type="password" name="password" value="<?php echo $row['password'];?>" required class="form-control mb-3">
<button type="submit" name="submit" class="btn btn-info mt-3">Update</button>
</form>
</div>
</div>
</div>

<div class="col-8">

</div>

</div>

</div>
</div>
</div>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$contact=$_POST['contact'];
	$email=$_POST['email'];
	$password=$_POST['password'];
	$city=$_POST['city'];
	$address=$_POST['address'];
	$sql="update user set name='$name', email='$email', contact='$contact', city='$city', address='$address', password='$password' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='user.php'
		alert('User Update Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='user.php'
		alert('Sorry try again later')</script>";
	}
}
?>