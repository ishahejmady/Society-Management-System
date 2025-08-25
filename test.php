<?php
$servername="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="visitor_entry";

$conn = mysqli_connect($servername, $username, $password) or die("Cannot Connect");
  mysqli_select_db($conn,$db_name) or die("Cannot select the database $db_name");

$sql="select * from $tbl_name";
$result =mysqli_query($conn,$sql);

$count=mysqli_num_rows($result);
if ($count >= 1){
  echo $count;
}
else{
  echo "N/A";
}
mysqli_close($conn);
?> 
<?php
$servername="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="staff";

$conn = mysqli_connect($servername, $username, $password) or die("Cannot Connect");
  mysqli_select_db($conn,$db_name) or die("Cannot select the database $db_name");

$sql="select * from $tbl_name";
$result =mysqli_query($conn,$sql);

$count=mysqli_num_rows($result);
if ($count >= 1){
  echo $count;
}
else{
  echo "N/A";
}
mysqli_close($conn);
?> 