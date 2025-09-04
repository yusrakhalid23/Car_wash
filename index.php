<?php
include_once "header.php";
?>
<div id="banner">
<div class="container">
<div class="row">
<div class="col-md-10">
<h2 class="banner-title">CarWash</h2>
<p class="lead">This project presents the development of a comprehensive car wash management system designed to streamline operations for administrators while enhancing the customer experience. The system includes features for admins to efficiently manage user accounts, services, bookings, and inventory, as well as track financial transactions and generate insightful reports. Admins can also run marketing campaigns to promote services and engage customers.</p>
</div>
</div>
</div>
</div>

<!--Banner End -->

<div class="container section">
  <div class="row">
    <div class="col-md-12">
      <h2 class="section-heading">Our Services</h2>
    </div>

    <!-- Open 24/7 -->
    <div class="col-md-3">
      <div class="service-box border">
        <span class="fa fa-stack fa-4x">
          <i class="fa fa-circle fa-stack-2x"></i>
          <i class="fa fa-clock-o fa-stack-1x fa-inverse"></i>
        </span>
        <h3 class="service-box-heading">Open 24/7</h3>
        <p class="service-box-text">Car Support</p>
      </div>
    </div>

    <!-- Safety Guarantee -->
    <div class="col-md-3">
      <div class="service-box border">
        <span class="fa fa-stack fa-4x">
          <i class="fa fa-circle fa-stack-2x"></i>
          <i class="fa fa-shield fa-stack-1x fa-inverse"></i>
        </span>
        <h3 class="service-box-heading">Safety Guarantee</h3>
        <p class="service-box-text">Work with guarantee</p>
      </div>
    </div>

    <!-- Undercar Wash -->
    <div class="col-md-3">
      <div class="service-box border">
        <span class="fa fa-stack fa-4x">
          <i class="fa fa-circle fa-stack-2x"></i>
          <i class="fa fa-car fa-stack-1x fa-inverse"></i>
        </span>
        <h3 class="service-box-heading">Undercar Wash</h3>
        <p class="service-box-text">Undercar wash with advance tools</p>
      </div>
    </div>

    <!-- Interior Cleaning -->
    <div class="col-md-3">
      <div class="service-box border">
        <span class="fa fa-stack fa-4x">
          <i class="fa fa-circle fa-stack-2x"></i>
          <i class="fa fa-paint-brush fa-stack-1x fa-inverse"></i>
        </span>
        <h3 class="service-box-heading">Interior Cleaning</h3>
        <p class="service-box-text">Best techniques for interior cleaning</p>
      </div>
    </div>

  </div>
</div>

<!--Service End -->

<div class="product-section">
<div class="container">
<div class="row">
<div class="col-md-12 mb-3">
<h2 class="section-heading">View Services</h2>
</div>
<div class="col-md-12 mb-2">
<div class="card-group">

<?php
$sql="select * from service ORDER BY id DESC LIMIT 4";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
?>
<div class="col-lg-3 col-md-4 mb-4">
<a href="service_single.php?id=<?php echo $row['id'];?>">
<div class="card">
<img src="image/<?php echo $row['image'];?>" class="card-img-top" height="200">
<div class="card-body">
<div class="card-title text-dark"><b><?php echo $row['title'];?></b></div>
<div class="card-text text-dark"><i>Rs. <?php echo number_format($row['price']);?></i></div>
<div class="card-text text-success"><?php echo $row['category'];?></div>
</div>
</div>
</a>
</div>
<?php } ?>


</div>
</div>
</div>
</div>
</div>

<!--Latest Product End-->

<div class="container">
<div class="row">
<div class="col-md-12 mt-3 mb-3">
<h2 class="section-heading">View Products</h2>
</div>
<div class="col-md-12 mb-2">
<div class="card-group">

<?php
$sql="select category.cat_name, product.id, product.pro_title, product.price, discount, product.description, image from product INNER JOIN category ON category.id=product.cat_id";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_array($result)){
?>
<div class="col-lg-3 col-md-4 mb-4">
<a href="product_single.php?id=<?php echo $row['id'];?>">
<div class="card">
<img src="image/<?php echo $row['image'];?>" class="card-img-top" height="200">
<div class="card-body">
<div class="card-title text-dark"><b><?php echo $row['pro_title'];?></b></div>
<div class="card-text text-dark"><i>Rs. <?php echo number_format($row['price']);?></i></div>
<div class="card-text text-success"><?php echo $row['cat_name'];?></div>
</div>
</div>
</a>
</div>
<?php } ?>

</div>
</div>

</div>
</div>


<!-- Newsletter Subscription Start -->
<div class="newsletter-section bg-light py-5">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-md-8">
        <h2 class="mb-3">Subscribe to Our Newsletter</h2>
        <p class="mb-4">Stay updated with our latest services, discounts, and car care tips. Enter your email to subscribe!</p>
        <form method="post" class="form-inline justify-content-center">
          <div class="form-group mb-2 mr-2">
            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
          </div>
          <button type="submit" name="subscribe" class="btn btn-warning mb-2">Subscribe</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Newsletter Subscription End -->
<?php
include_once "footer.php";
if(isset($_POST['subscribe'])){
	$email=$_POST['email'];	
	$sql="insert into newsletter values('','$email')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo "<script>window.location.href='index.php'
		alert('Newsletter subscribe successfully')</script>";
	}
	else
	{
		echo "<script>window.location.href='index.php'
		alert('Sorry!')</script>";
	}
}
?>