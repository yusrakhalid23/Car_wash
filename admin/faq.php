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
View FAQs
<a href="add_faq.php"><button class="btn btn-sm btn-info float-right"><i class="fa fa-plus"></i></button></a>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="data" class="table table-bordered table-hover">
<thead>
<tr>
<th>#</th>
<th>Question</th>
<th>Answer</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$sql="select * from faq";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
$i++;
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $row['question'];?></td>
<td><?php echo $row['answer'];?></td>
<td><a href="update_faq.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm mr-2 btn-info"><i class="fa fa-edit"></i></button></a><a href="delete_faq.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm btn-danger mt-2"><i class="fa fa-trash"></i></button></a></td>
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
