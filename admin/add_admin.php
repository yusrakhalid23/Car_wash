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
Add Admin
</div>
<div class="card-body">
<form method="post">
<label>Name</label>
<input type="text" name="name" class="form-control mb-2">
<label>Username</label>
<input type="text" name="username" class="form-control mb-2">
<label>Password</label>
<input type="password" name="password" class="form-control mb-2">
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
	$name=$_POST['name'];
	$username=$_POST['username'];
	$password=$_POST['password'];
	$sql="insert into admin values('','$name','$username','$password')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='admin.php'
		alert('Admin Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='admin.php'
		alert('Sorry try again later')</script>";
	}
}
?>