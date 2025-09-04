<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from service where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='service.php'
	alert('Service deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='service.php'
	alert('Sorry!');</script>";
	
}

?>