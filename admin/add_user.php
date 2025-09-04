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
Add User
</div>
<div class="card-body">
<form method="post">
<label>Name</label>
<input type="text" name="name" class="form-control mb-2" required>
<label>Email</label>
<input type="email" name="email" class="form-control mb-2" required>
<label>Contact</label>
<input type="text" name="contact" class="form-control mb-2" required>
<label>Password</label>
<input type="password" name="password" class="form-control mb-2" required>
<label>City</label>
<input type="text" name="city" class="form-control mb-2" required>
<label>Address</label>
<input type="text" name="address" class="form-control mb-2" required>
<label>Gender</label>
<select name="gender" class="form-control mb-2" required>
<option value="">- Select -</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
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
  $email=$_POST['email'];
  $contact=$_POST['contact'];
  $password=$_POST['password'];
  $city=$_POST['city'];
  $address=$_POST['address'];
  $gender=$_POST['gender'];
  $sql="insert into user values('','$name','$email','$contact','$password','$city','$address','$gender','1')";
  $result=mysqli_query($con, $sql);
	if($result){
		echo "<script>window.location.href='user.php'
		alert('User Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='user.php'
		alert('Sorry try again later')</script>";
	}
}
?>