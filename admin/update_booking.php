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
Update Booking
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from booking where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post">
  <label>Date & Time</label>
  <input type="datetime-local" name="date" value="<?php echo $row['date'];?>" class="form-control mb-2" required>

  <label>Status</label>
  <select name="status" class="form-control mb-2">
    <option value="1" <?php if($row['status']==1) echo "selected";?>>Confirm</option>
    <option value="2" <?php if($row['status']==2) echo "selected";?>>Reschedule</option>
    <option value="0" <?php if($row['status']==0) echo "selected";?>>Pending</option>
    <option value="-1" <?php if($row['status']==-1) echo "selected";?>>Cancel</option>
  </select>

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
	$date=$_POST['date'];
	$status=$_POST['status'];
	$sql="update booking set date='$date', status='$status' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='booking.php'
		alert('Booking Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='booking.php'
		alert('Sorry try again later')</script>";
	}
}
?>