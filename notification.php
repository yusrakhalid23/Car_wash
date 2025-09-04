<?php
include_once "header.php";
?>
<div class="container section">
<div class="row">
<div class="col-md-12 mb-3">
<h2 class="section-heading">View Notification</h2>
</div>
<div class="col-md-12 mb-2">
<table class="table table-bordered">
<thead class="bg-info table-dark">
<tr>
<th>#</th>
<th>Title</th>
<th>Date</th>
<th>Description</th>
</tr>
</thead>
<tbody>
<?php
$sql="select * from notification order by id DESC";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)>0){
$i=1;
while($row=mysqli_fetch_array($result)){
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $row['title'];?></td>
<td><?php echo date('d M, Y', strtotime($row['date']))?></td>
<td><?php echo $row['description'];?></td>
</tr>
<?php $i++; }  } else{?>
<tr>
<td colspan="4" class="text-center">No Record Available</td>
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