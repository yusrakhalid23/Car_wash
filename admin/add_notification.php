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
Add Notification
</div>
<div class="card-body">
<form method="post">
<label>Title</label>
<input type="text" name="title" class="form-control mb-3" required>
<label>Description</label>
<textarea name="description" rows="6" class="form-control mb-3" required></textarea>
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
	$description=$_POST['description'];
	$date=date('Y-m-d');
	$sql="insert into notification values('','$title','$date','$description')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='notification.php'
		alert('Notification Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='notification.php'
		alert('Sorry try again later')</script>";
	}
}
?>