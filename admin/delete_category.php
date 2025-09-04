<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from item where cat_id='$id'";
$result=mysqli_query($con,$sql);
$sql="delete from category where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='category.php'
	alert('Category deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='category.php'
	alert('Sorry!');</script>";
	
}

?>