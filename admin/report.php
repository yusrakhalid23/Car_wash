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
<form method="post" class="d-inline">
<div class="row">
<div class="col-md-6">
    Generate Report
</div>
<div class="col-md-4">
    <input type="month" name="month" class="form-control">
</div>
<div class="col-md-2">
    <button type="submit" name="submit" class="btn btn-info"><i class="fa fa-search"></i></button>
</div>
</div>
</form>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="data" class="table table-bordered table-hover">
<thead>
<tr>
<th>#</th>
<th>Service Name</th>
<th>Date</th>
<th>Price</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$total=0;
if(isset($_POST['submit']))
{
   $month=$_POST['month']; 
    $sql="select title, price, booking.* from booking INNER JOIN service on service.id=booking.service_id WHERE date_format(date,'%Y-%m')='$month'"; 
}
else{
   $sql="select title, price, booking.* from booking INNER JOIN service on service.id=booking.service_id"; 
}
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
$i++;
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $row['title'];?></td>
<td><?php echo date('d M, Y h:i A', strtotime($row['date']))?></td>
<td>Rs. <?php echo number_format($row['price']);?></td>
</tr>
<?php $total+=$row['price']; } ?>
<tr>
<td colspan="3">Total</td>
<td>Rs. <?php echo number_format($total);?></td>
</tr>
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
