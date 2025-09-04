<?php
include_once "header.php";
?>
<div class="container section">
<div class="row">
<div class="col-md-12 mb-3">
<h2 class="section-heading">View Booking</h2>
</div>
<div class="col-md-12 mb-2">
<table class="table table-bordered">
<thead class="bg-info table-dark">
<tr>
<th>#</th>
<th>Service</th>
<th>Price</th>
<th>Date</th>
<th>Payment Status</th>
<th>Payment Id</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php
$sql="select title, price, booking.* from booking INNER JOIN service on service.id=booking.service_id where user_id='".$user['id']."' order by booking.id DESC";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)>0){
$i=1;
while($row=mysqli_fetch_array($result)){
?>
<tr>
<td><?php echo $i;?></td>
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
</tr>
<?php $i++; }  } else{?>
<tr>
<td colspan="7" class="text-center">No Record Available</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
<?php
include_once "footer.php";
?>