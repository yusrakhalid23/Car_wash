<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from booking where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='booking.php'
	alert('Booking deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='booking.php'
	alert('Sorry!');</script>";
	
}

?>