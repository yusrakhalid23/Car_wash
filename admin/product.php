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
View Product
<a href="add_product.php"><button class="btn btn-sm btn-info float-right"><i class="fa fa-plus"></i></button></a>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="data" class="table table-bordered table-hover">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Category</th>
<th>Price</th>
<th>Available</th>
<th>Description</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i=0;
$sql="select product.id, cat_name, pro_title, price, discount, available, image, description from product INNER JOIN category on category.id=product.cat_id";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
$i++;
?>
<tr <?php echo ($row['available']<=5) ? "class='text-danger'" : ""?>>
<td><img src="../image/<?php echo $row['image'];?>" height="80"></td>
<td><?php echo $row['pro_title'];?></td>
<td><?php echo $row['cat_name'];?></td>
<td>Rs.<?php echo number_format($row['price']);?></td>
<td><?php echo $row['available'];?> In Stock</td>
<td><?php echo mb_strimwidth($row['description'], 0, 120, '...');?></td>
<td><a href="update_product.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm mr-2 btn-info"><i class="fa fa-edit"></i></button></a><a href="delete_product.php?id=<?php echo $row['id'];?>"><button class="btn btn-sm btn-danger mt-2"><i class="fa fa-trash"></i></button></a></td>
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
