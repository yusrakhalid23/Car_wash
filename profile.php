<?php
include_once "header.php";
?>
<div class="container my-5">
<div class="row">
<div class="col-md-7 m-auto">
<div class="card mt-5">
<div class="card-body">
<h3 class="text-center pt-2">Manage Profile</h3>
<form method="post" class="form-group">
<label>Name</label>
<input type="text" name="name" value="<?php echo $user['name'];?>" class="form-control mb-3" required>
<label>Email</label>
<input type="email" name="email" value="<?php echo $user['email'];?>" class="form-control mb-3" required>
<label>Contact</label>
<input type="text" name="contact" value="<?php echo $user['contact'];?>" class="form-control mb-3" required>
<label>Password</label>
<input type="password" name="password" value="<?php echo $user['password'];?>" class="form-control mb-3" required>
<label>City</label>
<input type="text" name="city" value="<?php echo $user['city'];?>" class="form-control mb-3" required>
<label>Address</label>
<input type="text" name="address" value="<?php echo $user['address'];?>" class="form-control mb-3" required>
<label>Gender</label>
<select name="gender" class="form-control mb-4" required>
<option value="<?php echo $user['gender'];?>"><?php echo $user['gender'];?></option>
<option value="male">Male</option>
<option value="female">Female</option>
</select>
<input type="submit" name="submit" value="Update" class="btn btn-info btn-block mt-4">
</form>
</div>
<div class="card-footer">
<p class="text-center">By clicking on update your profile will be updated.</p>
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
  	$_SESSION['user']=$email;
  	$sql="update user set name='$name', email='$email', contact='$contact', password='$password', city='$city', address='$address', gender='$gender' where id='".$user['id']."'";
  $result=mysqli_query($con, $sql);
	if($result)
	{
		echo "<script>window.location.href='profile.php'
		alert('Profile updated successfully')</script>";
	}
	else
	{
		echo "<script>window.location.href='profile.php'
		alert('Sorry!')</script>";
	}
}
?>