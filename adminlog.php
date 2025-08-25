<?php
$servername="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="admin_login";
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
	header("location: ./adminpage.php");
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

<?php
if(isset($_GET['sign']))
{
$uname=$_GET['uname'];
$email=$_GET['email'];
$pass=$_GET['pass'];
$conn=mysqli_connect($host,$username,$password,$db_name);
$sql="INSERT INTO $tbl_name values('$uname','$email','$pass')";
if(mysqli_query($conn,$sql))
echo "Successfully Signed-In";
else              
echo "Not Done";
}
?>