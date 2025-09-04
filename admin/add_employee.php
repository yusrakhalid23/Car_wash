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
Add Employee
</div>
<div class="card-body">
<form method="post" enctype="multipart/form-data">
  <label>Full Name</label>
  <input type="text" name="name" class="form-control mb-2" required>

  <label>Email</label>
  <input type="email" name="email" class="form-control mb-2">

  <label>Phone Number</label>
  <input type="text" name="phone" class="form-control mb-2">

  <label>Gender</label>
  <select name="gender" class="form-control mb-2">
    <option value="">- Select -</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
  </select>

  <label>Date of Birth</label>
  <input type="date" name="dob" class="form-control mb-2">

  <label>CNIC / National ID</label>
  <input type="text" name="cnic" class="form-control mb-2">

  <label>Address</label>
  <textarea name="address" rows="3" class="form-control mb-2"></textarea>

  <label>Role</label>
  <select name="role" class="form-control mb-2">
    <option value="">- Select Role -</option>
    <option value="Washer">Washer</option>
    <option value="Technician">Technician</option>
    <option value="Manager">Manager</option>
    <option value="Receptionist">Receptionist</option>
    <option value="Supervisor">Supervisor</option>
  </select>

  <label>Joining Date</label>
  <input type="date" name="joining_date" class="form-control mb-2">

  <label>Shift Timing</label>
  <input type="text" name="shift" placeholder="e.g., 9 AM - 5 PM" class="form-control mb-2">

  <label>Salary</label>
  <input type="number" name="salary" class="form-control mb-2">

  <label>Profile Picture</label>
  <input type="file" name="profile_pic" class="form-control mb-2">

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
	$phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $dob=$_POST['dob'];
    $cnic=$_POST['cnic'];
    $address=$_POST['address'];
    $role=$_POST['role'];
    $joining_date=$_POST['joining_date'];
    $shift=$_POST['shift'];
    $salary=$_POST['salary'];
    move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
	$img=$_FILES['img']['name'];
	$sql="insert into employee values('','$name','$email','$phone','$gender','$dob','$cnic','$address','$role','$joining_date','$shift','$salary','$img')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='employee.php'
		alert('Employee Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='employee.php'
		alert('Sorry try again later')</script>";
	}
}
?>