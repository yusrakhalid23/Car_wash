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
Update Admin
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from admin where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post">
<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name'];?>" class="form-control mb-2">
<label>Username</label>
<input type="text" name="username" value="<?php echo $row['username'];?>" class="form-control mb-2">
<label>Password</label>
<input type="password" name="password" value="<?php echo $row['password'];?>" class="form-control mb-2">
<button type="submit" name="submit" class="btn btn-info mt-3">Update</button>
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
	$name=$_POST['name'];
	$username=$_POST['username'];
	$password=$_POST['password'];
	$sql="update admin set name='$name', username='$username', password='$password' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='admin.php'
		alert('Admin Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='admin.php'
		alert('Sorry try again later')</script>";
	}
}
?>