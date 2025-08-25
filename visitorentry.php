<?php 
   $type = $_POST['type'];
   $nam = $_POST['nam'];
   $mob = $_POST['mob'];   
   $add = $_POST['add'];
   $bno = $_POST['bno'];
   $fno = $_POST['fno'];
   $vno = $_POST['vno'];
   $date = $_POST['date'];

   $conn = new mysqli('localhost','root','isha','society_management');
   if($conn->connect_error){
   	die('Connection Failed :'.$conn->connect_error);
   } else {
   	 $stmt=$conn->prepare("insert into visitor_entry(vistype, visname, phno, addr, build_no, flat_no, vehno, vtime) values(?, ?, ?, ?, ?, ?, ?, ?)");
   	$stmt->bind_param("ssdsssss", $type, $nam, $mob, $add, $bno, $fno, $vno, $date);
   	$stmt->execute();
   	echo "visitor entry record added ";
   	$stmt->close();
   	$conn->close();
   }
?>
