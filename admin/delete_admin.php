<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from admin where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='admin.php'
	alert('Admin deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='admin.php'
	alert('Sorry!');</script>";
	
}

?>