<?php 
   $type = $_POST['type'];
   $nam = $_POST['nam'];
   $mob = $_POST['mob'];
   $add = $_POST['add'];
   $fno = $_POST['fno'];
   $vno = $_POST['vno'];
   $date = $_POST['date'];

   $conn = new mysqli('localhost','root','isha','society_management');
   if($conn->connect_error){
    die('Connection Failed :'.$conn->connect_error);
   } else {
    $stmt=$conn->prepare("insert into visitor(vistype, vname, phno, addr, flatno, vehno, vtime) values(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssss", $type, $nam, $mob, $add, $fno, $vno, $date);
    $stmt->execute();
    echo "visitor entry record added ";
    $stmt->close();
    $conn->close();
   }

   function User() {
            var uname=document.getElementById("un").value;
            var ps=document.getElementById("pass").value;
            if (un=="mit" && ps=="123") {
                document.getElementById("stat").innerHTML="Successful";
            }
            else
            {
                document.getElementById("stat").innerHTML="Not Successful";
            }
        }
?>
