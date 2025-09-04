<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from faq where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='faq.php'
	alert('FAQ deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='faq.php'
	alert('Sorry!');</script>";
	
}

?>