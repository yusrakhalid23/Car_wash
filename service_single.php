<?php
include_once "header.php";
$id=$_REQUEST['id'];
$sql="select * from service where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<div id="bg-banner">
<div class="container">
<div class="row">
<div class="col-md-12">
<h1 class="bg-banner-title text-white">Book Your Service</h1>
</div>
</div>
</div>
</div>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href=""><?php echo $row['category'];?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $row['title'];?></li>
  </ol>
</nav>

<div class="container">
<div class="row">
<div class="col-md-6 my-5">
<img src="image/<?php echo $row['image'];?>" class="img-fluid preview-img img-thumbnail">
</div>
<div class="col-md-6 my-5">
<h2><?php echo $row['title'];?></h2>
<h6><?php echo $row['category'];?></h6>
<p>Rs. <?php echo $row['price'];?></p>
<p><?php echo $row['duration'];?> Minutes</p>
<p><?php echo $row['description'];?></p>
<h6 class="">Please Fill Below Info <i class="fa fa-bell"></i></h6>
<form method="post">
    <input type="hidden" name="price" value="<?php echo $row['price'];?>">
    <input type="text" class="form-control mb-3" required name="car_model" placeholder="Car Model" required>
    <input type="text" class="form-control mb-2" required name="car_type" placeholder="Your Car Type" required>
    <label>Date & Time</label>
    <input type="datetime-local" class="form-control mb-3" required name="date" required>
    <button type="submit" name="submit" <?php if(!isset($_SESSION['user'])) echo 'disabled';?> class="btn btn-info mt-1 w-100">Book Now</button>
</form>
    <!-- Collapsible Info Section -->
<button class="btn btn-outline-success mt-3 w-100" type="button" data-toggle="collapse" data-target="#collapseInfo" aria-expanded="false" aria-controls="collapseInfo">
  <i class="fa fa-info-circle"></i> More Service Info
</button>

<div class="collapse mt-3" id="collapseInfo">
  <div class="card card-body">
    <h5><i class="fa fa-flask mr-2 text-info"></i>Chemicals Used</h5>
    <ul>
      <li>All Purpose Cleaners</li>
      <li>Wash & Wax Shampoo</li>
      <li>Compounds</li>
      <li>Car Dressings</li>
    </ul>

    <h5 class="mt-4"><i class="fa fa-truck mr-2 text-success"></i>Home Delivery Charges</h5>
    <p>200 Rs fuel charges. Rising fuel charges we are still bearing by the company and we are passing very little to our dear customers.</p>

    <h5 class="mt-4"><i class="fa fa-car mr-2 text-warning"></i>Car Care Instructions</h5>
    <p>Always use Microfibre Towels For Cleaning Purposes. Don’t clean your dry car. Ensure it’s washed properly before cleaning it.</p>
  </div>
</div>
</div>
    
<div class="col-md-6 mb-5">
<h3 class="pt-3">View Rating</h3>
<?php
$rating=0;
$sql="select name, rating, review from feedback INNER JOIN user on user.id=feedback.user_id where service_id='$id'";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)>0){
$totalreview=mysqli_num_rows($result);
while($row=mysqli_fetch_array($result)){
	$rating+=$row['rating'];
}
?>

<h5>Average Rating: <?php echo round($rating/$totalreview,2);?> Star / 5 Star</h5>
<p class="line-height">Based on <?php echo $totalreview;?> review</p>

<?php
}
else{
	echo '<p>No record found</p>';	
}

$sql1="select name, rating, review from feedback INNER JOIN user on user.id=feedback.user_id where service_id='$id'";
$result1=mysqli_query($con,$sql1);
if(mysqli_num_rows($result1)>0){
$totalreview=mysqli_num_rows($result);
while($row1=mysqli_fetch_array($result1)){
?>
<span class="line-height"><?php echo $row1['name'];?></span><br>
<?php
	for($j=1;$j<=$row1['rating'];$j++){
		echo '<i class="fa fa-star pr-1 text-warning"></i>';
	}
	for($k=1;$k<=(5-$row1['rating']);$k++){
		echo '<i class="fa fa-star pr-1"></i>';
	}
?>
<p class="line-height pt-1 pb-1"><?php echo $row1['review'];?></p>
<hr>
<?php }
}
 ?>

</div>
<div class="col-md-6 mb-5">
<?php
if(isset($_SESSION['user'])){
?>
<form method="post">
<label>Rating</label>
<select name="rating" class="form-control mb-3" required>
<option value="">- Select -</option>
<option value="1">1 Star</option>
<option value="2">2 Star</option>
<option value="3">3 Star</option>
<option value="4">4 Star</option>
<option value="5">5 Star</option>
</select>
<label>Review</label>
<textarea name="review" class="form-control mb-2" required rows="4"></textarea>
<button type="submit" name="feedback" class="btn btn-info mt-2">Submit</button>
</form>
<?php } ?>
</div>

</div>
</div>
<?php
include_once "footer.php";
include_once "function.php";
if(isset($_POST['submit']))
{
   $car_model=$_POST['car_model'];
    $car_type=$_POST['car_type'];
    $date=$_POST['date'];
    $price=$_POST['price'];
    $subject= 'CarWash';
	$body= 'Thank Your for your booking with <b>CarWash</b><br>Dear customer your booking has been sent and booking Date & Time is '.$date.'<br>Best Regards,<br>CarWash';
    $sql="insert into booking values('','".$user['id']."','$id','$car_model','$car_type','$date','Pending','','0')";
    $result=mysqli_query($con,$sql);
    $_SESSION['booking_id']=mysqli_insert_id($con);
    $_SESSION['FEE'] = $price;
    if($result && sendEmail($user['email'],$user['name'],$subject,$body))
    {
        // Redirect to Stripe session
        echo "<form id='payform' method='post' action='create_checkout_session.php'>
                <input type='hidden' name='fee' value='$price' />
              </form>
              <script>document.getElementById('payform').submit();</script>";
        exit();
    }
    else{
        echo "<script>alert('Sorry try again later')</script>";
    }
}
if(isset($_POST['feedback'])){
	$rating=$_POST['rating'];
	$review=$_POST['review'];
	$sql="insert into feedback values('','$id','".$user['id']."','$rating','$review')";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='service_single.php?id=".$id."'
		alert('Feedback sent successfully')</script>";	
	}
	else{
		echo "<script>alert('Sorry, something went wrong')</script>";	
		
	}
}
?>