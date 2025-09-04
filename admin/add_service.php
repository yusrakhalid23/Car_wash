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
Add Service
</div>
<div class="card-body">
<form method="post" enctype="multipart/form-data">
  <label>Title</label>
  <input type="text" name="title" class="form-control mb-2" required>

  <label>Category</label>
    <select name="category" class="form-control mb-2" required>
      <option value="">- Select -</option>
      <option value="Hand Wash">Hand Wash</option>
      <option value="Interior Wipe">Interior Wipe</option>
      <option value="Vacuum Interior">Vacuum Interior</option>
      <option value="Compound Wax">Compoundwax</option>
      <option value="Headlights">Headlights</option>
      <option value="Engine Wash">Engine Wash</option>
      <option value="Tire Shine">Tire Shine</option>
      <option value="Car Wax">Car Wax</option>
      <option value="Waterless Wash (Eco-friendly)">Waterless Wash (Eco-friendly)</option>
    </select>


  <label>Price (₨)</label>
  <input type="number" name="price" step="0.01" class="form-control mb-2" required>

  <label>Service Duration (Minutes)</label>
  <input type="number" name="duration" class="form-control mb-2" required>

  <label>Availability</label>
  <select name="status" class="form-control mb-2">
    <option value="1">Available</option>
    <option value="0">Unavailable</option>
  </select>


  <label>Tools Required (Comma-separated)</label>
  <input type="text" name="tools" placeholder="e.g. vacuum, foam sprayer" class="form-control mb-2">

  <label>Image</label>
  <input type="file" name="img" class="form-control mb-2">

  <label>Description</label>
  <textarea name="description" rows="5" class="form-control mb-2" required></textarea>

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
	$category=$_POST['category'];
	$price=$_POST['price'];
    $duration=$_POST['duration'];
    $status=$_POST['status'];
    $tools=$_POST['tools'];
	$description=$_POST['description'];
	
	move_uploaded_file($_FILES['img']['tmp_name'],"../image/".$_FILES['img']['name']);
	$img=$_FILES['img']['name'];
	$sql="insert into service values('','$title','$category','$price','$duration','$status','$tools','$img','$description')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='service.php'
		alert('Service Added Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='service.php'
		alert('Sorry try again later')</script>";
	}
}
?>