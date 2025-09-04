<?php
include_once "admin/dbc.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>CarWash</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">
<div class="row">
<div class="col-md-6">
<h3 class="my-4 font-weight-bold"><a href="index.php" class="text-dark">CarWash</a></h3>
</div>
<div class="col-md-6 py-4">
<form method="post" action="search.php" class="form-inline float-right">
<div class="input-group">
    <input class="form-control" type="text" name="keyword" required placeholder="Search here...">
    <div class="input-group-append">
    <button class="btn btn-info" type="submit" name="search">Search</button>
    </div>
    </div>
  </form>

</div>
</div>
</div>
	<nav class="navbar navbar-expand-lg bg-info navbar-dark sticky-top">
		<div class="container">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
  <ul class="navbar-nav">
   <li class="nav-item">
        <a class="nav-link" href="index.php" id="link">Home</a>
   </li> 
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
        Category
      </a>
      <div class="dropdown-menu">
      <?php
	  $sql="select * from category";
	  $result=mysqli_query($con,$sql);
	  while($row=mysqli_fetch_array($result)){
	  ?>
        <a class="dropdown-item" href="category.php?id=<?php echo $row['id'];?>"><?php echo $row['cat_name'];?></a>
        <?php } ?>
      </div>
    </li>  
    <li class="nav-item">
         <a class="nav-link" href="contact.php" id="link">Contact Us</a>
    </li>
      <?php
      if(isset($_SESSION['user'])){  
	 		$sql="select * from user where email='".$_SESSION['user']."'";
			$result=mysqli_query($con,$sql);
			$user=mysqli_fetch_array($result);
	  ?>
      <li class="nav-item">
         <a class="nav-link" href="booking.php" id="link">Booking</a>
    </li>
      <li class="nav-item">
         <a class="nav-link" href="notification.php" id="link">Notification</a>
    </li>
    <li class="nav-item">
         <a class="nav-link" href="profile.php" id="link">Profile</a>
    </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php" id="link"><i class="fa fa-power-off"></i> Logout</a>
      </li> 
      
      <?php
	  }
	  else{
		  ?>     
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="login.php" id="link">Login</a>
          </li>
      </ul>
      <?php } ?>

    </div>
    </div>
</nav>