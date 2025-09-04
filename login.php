<?php
include_once "header.php";
?>
<div class="container my-5">
<div class="row">
<div class="col-md-5 m-auto">
<div class="card mt-5">
<div class="card-body">
<div class="text-center">
<img src="image/user.png" class="user-img mt-3">
</div>
<h3 class="text-center pt-2">Sign In</h3>
<form method="post" class="form-group">
<label>Email</label>
<input type="email" name="email" required class="form-control mb-3">
<label>Password</label>
<input type="password" name="password" required class="form-control mb-3">
<input type="submit" name="submit" value="Sign In" class="btn btn-info btn-block mt-4 mb-2">
</form>
</div>
<div class="card-footer">
<p class="text-center">Not a member? <span class="text-info"><a href="register.php" class="text-decoration-none">Create an account</a></span></p>
</div>
</div>
</div>
</div>
</div>
<?php
include_once "footer.php";
if(isset($_POST['submit'])){
	$email=$_POST['email'];
	$password=$_POST['password'];
	$sql="select * from user where email='$email' and password='$password'";
	$result=mysqli_query($con,$sql);
	$row=mysqli_fetch_array($result);
	if($row){
		$_SESSION['user']=$email;
		echo '<script>window.location.href="index.php"</script>';
	}
	else
	{
		echo "<script>alert('Invalid Email or Password!');</script>";	
	}

}
?>