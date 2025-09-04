<?php
include_once "header.php";
?>
<div id="bg-banner">
<div class="container">
<div class="row">
<div class="col-md-12">
<h1 class="bg-banner-title text-white">Contact Us</h1>
</div>
</div>
</div>
</div>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
  </ol>
</nav>

<div class="container">
<div class="row body-content">
        <div class="col">
            <div class="card">
                <div class="card-header bg-primary text-white"><i class="fa fa-envelope"></i> Contact us.
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control" id="name" aria-describedby="emailHelp" placeholder="Enter name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp" placeholder="Enter email" required>
                            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea name="message" class="form-control" id="message" rows="6" required></textarea>
                        </div>
                        <div class="mx-auto">
                        <button type="submit" name="submit" class="btn btn-primary text-right">Submit</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card bg-light mb-3">
                <div class="card-header bg-success text-white text-uppercase"><i class="fa fa-home"></i> Address</div>
                <div class="card-body">
                    <p>Virtual University of Pakistan</p>
                    <p>Pakistan</p>
                    <p>Email : info@carwash.com</p>
                    <p>Tel. +92 300 9829890</p>

                </div>

            </div>
        </div>
    <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header bg-warning text-white"><i class="fa fa-question-circle"></i> Frequently Asked Questions 
                </div>
                <div class="card-body">
                    <?php
					$sql="select * from faq";
					$result=mysqli_query($con,$sql);
					while($row=mysqli_fetch_array($result)){
					?>
                    <h4>Q: <?php echo $row['question'];?></h4>
                    <p> <?php echo $row['answer'];?></p>
                    <hr>
                    
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include_once "footer.php";
if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$email=$_POST['email'];
	$message=$_POST['message'];
	
	$sql="insert into contact values('','$name','$email','$message')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo "<script>window.location.href='contact.php'
		alert('Message sent successfully')</script>";
	}
	else
	{
		echo "<script>window.location.href='contact.php'
		alert('Sorry!')</script>";
	}
}
?>