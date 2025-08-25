<?php
	include('conn.php');
	$id=$_GET['id'];
 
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

    mysqli_query($conn,"update `staff` set firstname='$fname', lastname='$lname', phoneno='$sphno', dob='$dob', address='$addr', quali='$qua', aadhar='$aadhar', category='$cat', bname='$bname', bankno='$bno', code='$bcode' where sid='$id'");
 
	header('location:viewstaff.php');
?>