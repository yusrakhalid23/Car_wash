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

<div class="col-12 my-5">
<div class="card">
<div class="card-header">
View Booking
</div>
<div class="card-body">
<div class="table-responsive">
<table id="data" class="table table-bordered table-hover">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Title</th>
<th>Price</th>
<th>Date</th>
<th>Payment Status</th>
<th>Payment Id</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$sql="select user.name, title, price, booking.* from booking INNER JOIN service on service.id=booking.service_id INNER JOIN user on user.id=booking.user_id order by booking.id desc";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
$i++;
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo $row['title'];?></td>
<td>Rs. <?php echo number_format($row['price']);?></td>
<td><?php echo date('d M, Y h:i A', strtotime($row['date']))?></td>
<td><?php echo $row['payment_status'];?></td>
<td><?php echo $row['payment_id'];?></td>
<td>
<?php
if($row['status']==0){
	echo "<i class='badge badge-warning'>Pending</i>";
	
}
else if($row['status']==1){
	echo "<i class='badge badge-primary'>Confirm</i>";
	
}
else if($row['status']==2){
	echo "<i class='badge badge-info'>Reschedule</i>";
	
}
else{
	echo "<i class='badge badge-danger'>Rejected</i>";
	
}
?>
</td>
<td><a href="update_booking.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm mr-2 btn-info"><i class="fa fa-edit"></i></button></a><a href="delete_booking.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm btn-danger mt-2"><i class="fa fa-trash"></i></button></a></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

</div>

</div>
</div>
</div>
</body>
</html>
<script>
$(document).ready(function(){
$('#data').DataTable();
});
</script>
