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
Update Service
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from service where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post" enctype="multipart/form-data">
  <label>Title</label>
  <input type="text" name="title" value="<?php echo $row['title'];?>" class="form-control mb-2" required>

  <label>Category</label>
    <select name="category" class="form-control mb-2" required>
      <option value="<?php echo $row['category'];?>">- Select -</option>
      <option value="Hand Wash">Hand Wash</option>
      <option value="Interior Wipe">Interior Wipe</option>
      <option value="Vacuum Interior">Vacuum Interior</option>
      <option value="Compound Wax">Compound Wax</option>
      <option value="Headlights">Headlights</option>
      <option value="Engine Wash">Engine Wash</option>
      <option value="Tire Shine">Tire Shine</option>
      <option value="Car Wax">Car Wax</option>
    </select>


  <label>Price (₨)</label>
  <input type="number" name="price" value="<?php echo $row['price'];?>" step="0.01" class="form-control mb-2" required>

  <label>Service Duration (Minutes)</label>
  <input type="number" name="duration" value="<?php echo $row['duration'];?>" class="form-control mb-2" required>

  <label>Availability</label>
  <select name="status" class="form-control mb-2">
    <option value="1" <?php if($row['status']==1) echo "selected";?>>Available</option>
    <option value="0" <?php if($row['status']==0) echo "selected";?>>Unavailable</option>
  </select>


  <label>Tools Required (Comma-separated)</label>
  <input type="text" name="tools" value="<?php echo $row['tools']?>" placeholder="e.g. vacuum, foam sprayer" class="form-control mb-2">

  <label>Image</label>
  <input type="file" name="img" class="form-control mb-2">

  <label>Description</label>
  <textarea name="description" rows="5" class="form-control mb-2" required><?php echo $row['description']?></textarea>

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
	$category=$_POST['category'];
	$price=$_POST['price'];
    $duration=$_POST['duration'];
    $status=$_POST['status'];
    $tools=$_POST['tools'];
	$description=$_POST['description'];
	
	if(!empty($_FILES['img']['name']))
	{
		move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
		$img=$_FILES['img']['name'];
	}
	else{
		$img=$row['image'];
	}
	$sql="update service set title='$title', category='$category', price='$price', duration='$duration', status='$status', tools='$tools', image='$img', description='$description' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='service.php'
		alert('Service Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='service.php'
		alert('Sorry try again later')</script>";
	}
}
?>