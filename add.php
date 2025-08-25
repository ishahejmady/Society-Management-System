<?php
	include('conn.php');
 
	$fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $sphno=$_POST['sphno'];
	$dob=$_POST['dob'];
	$addr=$_POST['addr'];
	$qua=$_POST['qua'];
	$aadhar=$_POST['aadhar'];
	$cat=$_POST['cat'];
	$bname=$_POST['bname'];
    $bno=$_POST['bno'];
    $bcode=$_POST['bcode'];
 
	mysqli_query($conn,"INSERT INTO `staff` (firstname,lastname,phoneno,dob,address,quali,aadhar,category,bname,bankno,code) values ('$fname','$lname','$sphno','$dob','$addr','$qua','$aadhar','$cat','$bname','$bno','$bcode')");

	header('location:index.php');
 
?>