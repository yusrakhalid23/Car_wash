<?php
include_once "header.php";
?>
<div class="container my-5">
<div class="row">
<div class="col-md-7 m-auto">
<div class="card mt-5">
<div class="card-body">
<div class="text-center">
<img src="image/user.png" class="user-img mt-3">
</div>
<h3 class="text-center pt-2">Sign Up</h3>
<form method="post" class="form-group">
<label>Name</label>
<input type="text" name="name" required class="form-control mb-3">
<label>Email</label>
<input type="email" name="email" required class="form-control mb-3">
<label>Contact</label>
<input type="text" name="contact" required class="form-control mb-3">
<label>City</label>
<input type="text" name="city" class="form-control mb-3" required>
<label>Address</label>
<input type="text" name="address" required class="form-control mb-3">
<label>Password</label>
<input type="password" name="password" required class="form-control mb-3">
<label>Gender</label>
<select name="gender" class="form-control mb-3" required>
<option value="">- Select -</option>
<option value="male">Male</option>
<option value="female">Female</option>
</select>
<input type="submit" name="submit" value="Sign Up" class="btn btn-info btn-block mt-4">
</form>
</div>
<div class="card-footer">
<p class="text-center">Already have an account? <span class="text-info"><a href="login.php" class="text-decoration-none">Sign In</a></span></p>
</div>
</div>
</div>
</div>
</div>
<?php
include_once "footer.php";
if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$contact=$_POST['contact'];
	$city=$_POST['city'];
	$email=$_POST['email'];
	$password=$_POST['password'];
	$address=$_POST['address'];
	$gender=$_POST['gender'];
	
	$sql="insert into user values('','$name','$email','$contact','$password','$city','$address','$gender')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo "<script>window.location.href='login.php'
		alert('Account created successfully')</script>";
	}
	else
	{
		echo "<script>window.location.href='register.php'
		alert('Sorry!')</script>";
	}
}
?>