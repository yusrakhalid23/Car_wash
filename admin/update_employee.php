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
Update Employee
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from employee where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post" enctype="multipart/form-data">
  <label>Full Name</label>
  <input type="text" name="name" value="<?php echo $row['name'];?>" class="form-control mb-2" required>

  <label>Email</label>
  <input type="email" name="email" value="<?php echo $row['email'];?>" class="form-control mb-2">

  <label>Phone Number</label>
  <input type="text" name="phone" value="<?php echo $row['phone'];?>" class="form-control mb-2">

  <label>Gender</label>
  <select name="gender" class="form-control mb-2">
    <option value="<?php echo $row['gender'];?>">- Select -</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
  </select>

  <label>Date of Birth</label>
  <input type="date" name="dob" value="<?php echo $row['dob'];?>" class="form-control mb-2">

  <label>CNIC / National ID</label>
  <input type="text" name="cnic" value="<?php echo $row['cnic'];?>" class="form-control mb-2">

  <label>Address</label>
  <textarea name="address" rows="3" class="form-control mb-2"><?php echo $row['address'];?></textarea>

  <label>Role</label>
  <select name="role" class="form-control mb-2">
    <option value="<?php echo $row['role'];?>">- Select Role -</option>
    <option value="Washer">Washer</option>
    <option value="Technician">Technician</option>
    <option value="Manager">Manager</option>
    <option value="Receptionist">Receptionist</option>
    <option value="Supervisor">Supervisor</option>
  </select>

  <label>Joining Date</label>
  <input type="date" name="joining_date" value="<?php echo $row['joining_date'];?>" class="form-control mb-2">

  <label>Shift Timing</label>
  <input type="text" name="shift" value="<?php echo $row['shift'];?>" placeholder="e.g., 9 AM - 5 PM" class="form-control mb-2">

  <label>Salary</label>
  <input type="number" name="salary" value="<?php echo $row['salary'];?>" class="form-control mb-2">

  <label>Profile Picture</label>
  <input type="file" name="profile_pic" class="form-control mb-2">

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
    if(!empty($_FILES['img']['name']))
	{
		move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
		$img=$_FILES['img']['name'];
	}
	else{
		$img=$row['image'];
	}
	$sql = "UPDATE employee SET name='$name', email='$email', phone='$phone', gender='$gender', dob='$dob', cnic='$cnic', address='$address', role='$role', joining_date='$joining_date', shift='$shift', salary='$salary', img='$img' WHERE id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='employee.php'
		alert('Employee Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='employee.php'
		alert('Sorry try again later')</script>";
	}
}
?>