<?php
include_once "header.php";
$id=$_REQUEST['id'];
$sql="select product.*, cat_name from product INNER JOIN category on category.id=product.cat_id where product.id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<div id="bg-banner">
<div class="container">
<div class="row">
<div class="col-md-12">
<h1 class="bg-banner-title text-white">Shop</h1>
</div>
</div>
</div>
</div>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="category.php?id=<?php echo $row['cat_id'];?>"><?php echo $row['cat_name'];?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $row['pro_title'];?></li>
  </ol>
</nav>

<div class="container">
<div class="row">
<div class="col-md-6 my-5">
<img src="image/<?php echo $row['image'];?>" class="img-fluid preview-img img-thumbnail">
</div>
<div class="col-md-6 my-5">
<h2><?php echo $row['pro_title'];?></h2>
<h6><?php echo $row['cat_name'];?></h6>
<p>Rs. <?php echo $row['price'];?></p>
<p><?php echo $row['description'];?></p>
<h6 class="font-weight-bold">Available Product:</h6>
<p class="line-height"><?php echo $row['available'];?> Product</p>
</div>

</div>
</div>
<?php
include_once "footer.php";

?>