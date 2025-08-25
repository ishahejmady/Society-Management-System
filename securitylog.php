<?php
$servername="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="security_login";
?>
<?php
if(isset($_POST['submit']))
{
	$conn = mysqli_connect($servername, $username, $password) or die("Cannot Connect");
	mysqli_select_db($conn,$db_name) or die("Cannot select the database $db_name");
	$username=$_POST['username'];
	$password=$_POST['password'];

	if($username!=''&& $password!='')
	{
		$sql="SELECT * FROM $tbl_name where username='$username' and password='$password'";
		$result= mysqli_query($conn,$sql);

$count=mysqli_num_rows($result);
if($count==1)
{
	header("location: ./test.html")	;
}
else
{
	echo "Invalid username or password";
}
}
else{
	echo ("Enter both username/password");
}
mysqli_close($conn);
}
?>