<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from employee where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='employee.php'
	alert('Employee deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='employee.php'
	alert('Sorry!');</script>";
	
}

?>