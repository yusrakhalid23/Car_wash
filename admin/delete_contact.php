<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from contact where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='contact.php'
	alert('Contact deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='contact.php'
	alert('Sorry!');</script>";
	
}

?>