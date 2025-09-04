<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from notification where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='notification.php'
	alert('Notification deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='notification.php'
	alert('Sorry!');</script>";
	
}

?>