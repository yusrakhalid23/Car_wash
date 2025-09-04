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
<div class="col-5 my-5">
<div class="card">
<div class="card-header">
Update FAQ
</div>
<div class="card-body">
<?php
$id=$_REQUEST['id'];
$sql="select * from faq where id='$id'";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
?>
<form method="post">
<label>Question</label>
<input type="text" name="question" value="<?php echo $row['question'];?>" class="form-control mb-3" required>
<label>Answer</label>
<textarea name="answer" rows="6" class="form-control mb-3" required><?php echo $row['answer'];?></textarea>
<button type="submit" name="submit" class="btn btn-info mt-3">Update</button>
</form>
</div>
</div>
</div>



</div>

</div>
</div>
</div>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$question=$_POST['question'];
	$answer=$_POST['answer'];
	
	$sql="update faq set question='$question', answer='$answer' where id='$id'";
	$result=mysqli_query($con,$sql);
	if($result){
		echo "<script>window.location.href='faq.php'
		alert('FAQ Updated Successfully')</script>";
	}
	else{
		echo "<script>window.location.href='faq.php'
		alert('Sorry try again later')</script>";
	}
}
?>