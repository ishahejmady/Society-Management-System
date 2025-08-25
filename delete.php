<?php
	$id=$_GET['id'];
	include('conn.php');
	mysqli_query($conn,"delete from `staff` where sid='$id'");
	header('location:viewstaff.php');
?>