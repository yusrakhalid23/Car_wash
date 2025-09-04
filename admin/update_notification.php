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
Update Notification
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from notification where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post">
<label>Title</label>
<input type="text" name="title" value="<?php echo $row['title'];?>" class="form-control mb-3" required>
<label>Description</label>
<textarea name="description" rows="6" class="form-control mb-3" required><?php echo $row['description'];?></textarea>
<button type="submit" name="submit" class="btn btn-info mt-3">Update</button>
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
	
	$sql="update notification set title='$title', description='$description' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='notification.php'
		alert('Notification Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='notification.php'
		alert('Sorry try again later')</script>";
	}
}
?>