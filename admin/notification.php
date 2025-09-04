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
View Notification
<a href="add_notification.php"><button class="btn btn-sm btn-info float-right"><i class="fa fa-plus"></i></button></a>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="data" class="table table-bordered table-hover">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Date</th>
<th>Description</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$sql="select * from notification";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
$i++;
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $row['title'];?></td>
<td><?php echo date('d m Y',strtotime($row['date']));?></td>
<td><?php echo $row['description'];?></td>
<td><a href="update_notification.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm mr-2 btn-info"><i class="fa fa-edit"></i></button></a><a href="delete_notification.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm btn-danger mt-2"><i class="fa fa-trash"></i></button></a></td>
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
