<?php
include_once "session.php";
$id=$_REQUEST['id'];
$sql="delete from product where id='$id'";
$result=mysqli_query($con,$sql);
if($result){
	echo "<script>window.location.href='product.php'
	alert('Product deleted successfully');</script>";
	
}
else{
	echo "<script>window.location.href='product.php'
	alert('Sorry!');</script>";
	
}

?>