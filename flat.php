<?php
session_start();
$host='localhost';
$username = 'root';
$password = 'isha';
$db_name = 'society_management';
$conn = mysqli_connect("localhost","root","isha","society_management");
 
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
  
?>

<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Flat</title>
    <link rel="stylesheet" href="flat.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>
<div class="sidebar">
    <div class="logo-details">
      <i class='bx bx-building-house'></i>
      <span class="logo_name">Society Yard</span>
    </div>
    <ul class="nav-links">
        <li>
          <a href="#">
            <i class='bx bx-grid-alt' ></i>
            <span class="links_name" id="dash">Dashboard</span>
          </a>
        </li>

        <li>
          <a href="#">
            <i class='bx bx-money'></i>
            <span class="links_name" id="exp">Expenditure</span>
          </a>
        </li>


        <li>
          <a href="#" class="active">
            <i class='bx bx-list-ul' ></i>
            <span class="links_name" id="flat">Flat</span>
          </a>
        </li>

        <li>
          <a href="#">
            <i class='bx bx-pie-chart-alt-2' ></i>
            <span class="links_name" id="mainten">Maintenence</span>
          </a>
        </li>

        <li>
          <a href="#">
            <i class='bx bx-clipboard'></i>
            <span class="links_name" id="notice">Notice</span>
          </a>
        </li>

        <li>
          <a href="#">
            <i class='bx bx-user-pin'></i>
            <span class="links_name" id="secsign">Security Signup</span>
          </a>
        </li>

        <li>
          <a href="#">
            <i class='bx bx-group' ></i>
            <span class="links_name" id="staf">Staff</span>
          </a>
        </li>
        
        <li>
          <a href="#">
            <i class='bx bx-coin-stack' ></i>
            <span class="links_name" id="visitor">Visitor</span>
          </a>
        </li>
        
        <li class="log_out">
          <a href="#">
            <i class='bx bx-log-out'></i>
            <span class="links_name" id="logout">Log out</span>
          </a>
        </li>
      </ul>
    </div>

    <section class="home-section">
    <nav>
      <div class="sidebar-button">
        <i class='bx bx-menu sidebarBtn'></i>
        <span class="dashboard">Flat</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

     <div class="home-content">
        <form action="insertflat.php">
          <input type="submit" name="addflat" class="addflat" value="+   Add Flat Record"></form>
          <form action="#">
        <div class="overview-boxes">
        <div class="box1">   
        <div class="box1title">Select Building Name:</div>
        <center>
            <select name="buildname" class="dd">
              <option value="" disabled selected hidden> Select Building Name</option>
              <option>A</option>
              <option>B</option>
              <option>C</option>
              <option>D</option>
            </select>
            <br>
            </center>
 
</div>

 <div class="box2">
<div class="box2title">Select Flat No:</div> 

            <select name="flno" class="dd2">
              <option value="" disabled selected hidden>Select Flat No</option>
              <option>101</option>
              <option>102</option>
              <option>103</option>
              <option>104</option>
              <option>201</option>
              <option>202</option>
              <option>203</option>
              <option>204</option>
              <option>301</option>
              <option>302</option>
              <option>303</option>
              <option>304</option>
              <option>401</option>
              <option>402</option>
              <option>403</option>
              <option>404</option>
              <option>501</option>
              <option>502</option>
              <option>503</option>
              <option>504</option>
            </select>
          </div>
</div>

<button type="submit" name="search" class="srch">Show Details</button>




<div class="overview-boxes">
  <div class="box3">
    <center>
      <?php
          if(isset($_GET['search'])) {
          $buildname=$_GET['buildname'];
          $flno=$_GET['flno'];
          $sql = "SELECT * FROM owner where build_name='$buildname' and flat_no='$flno'";
          $result=mysqli_query($conn,$sql);
mysqli_num_rows($result);
if(mysqli_num_rows($result)== 0)
{
  echo "No record found";
}else {
  foreach($result as $row)
                {
            ?>
<table cellpadding="10" cellspacing="20" align="CENTER">
    <tr><td>Building Name:<td><input name="bno" value="<?php echo $row['build_name']; ?>"><br></td></td></tr>
    <tr><td>Flat No:<td><input name="fno" value="<?php echo $row['flat_no']; ?>"></td></td></tr><br>  
    <tr><td>Owner Name:<td><input type="text" name="oname" value="<?php echo $row['oname']; ?>"></td></td></tr><br>
    <tr><td>Contact Number:<td><input type="text" name="contact" value="<?php echo $row['contact']; ?>"><br></td></td></tr>
    <tr><td>Alternative Contact Number:<td><input type="text" name="altercon" value="<?php echo $row['alter_contact']; ?>"><br></td></td></tr>
    <tr><td>Total Members<td><input type="text" name="totmem" value="<?php echo $row['total_members']; ?>"><br></td></td></tr>
    <tr><td>Total Vehicles<td><input type="text" name="totveh" value="<?php echo $row['total_vehicle']; ?>"></input><br></td></td></tr>
    <tr><td>Parking Number<td><input type="text" name="pno" value="<?php echo $row['parking_no']; ?>"></td></td></tr></table>
      </center>
              
    <center><button type="submit" name="update" class="update">Update Record</button></center>
   <?php
}
}
}
?>
<?php 
if (isset($_GET['update'])) {

$buildname=$_GET['bno'];
$flno=$_GET['fno'];
$oname=$_GET['oname'];
$contact=$_GET['contact'];
$altercon=$_GET['altercon'];
$totmem=$_GET['totmem'];
$totveh=$_GET['totveh'];
$pno=$_GET['pno'];


$conn=mysqli_connect($host,$username,$password,$db_name);
$sql="UPDATE owner SET build_name='$buildname',flat_no='$flno',oname='$oname',contact='$contact',alter_contact='$altercon',total_members='$totmem',total_vehicle='$totveh',parking_no='$pno' where build_name='$buildname' and flat_no='$flno'";
if(mysqli_query($conn,$sql))
echo "Record Updated Successfully";
else              
echo "Not Done";
}

?>
  
  </div>
</div>
</form>
</div>
    
  </section>
  <script>
   let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");
sidebarBtn.onclick = function() {
  sidebar.classList.toggle("active");
  if(sidebar.classList.contains("active")){
  sidebarBtn.classList.replace("bx-menu" ,"bx-menu-alt-right");
}else
  sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
}


      document.getElementById('staf').onclick= function(){
        location.href= "staff.php"
      };
    
      document.getElementById('notice').onclick= function(){
        location.href= "notice.php"};

      document.getElementById('mainten').onclick= function(){
        location.href= "mainten.php"};

      document.getElementById('visitor').onclick= function(){
        location.href= "visitorpage.php"};
  
      document.getElementById('dash').onclick= function(){
        location.href= "adminpage.php"};

      document.getElementById('logout').onclick= function(){
        location.href= "adminlogin.php"};

      document.getElementById('secsign').onclick= function(){
        location.href= "security_signup.php"};

      document.getElementById('exp').onclick= function(){
        location.href= "expenses.php"};

      document.getElementById('flattt').onclick= function(){
        location.href= "insertflat.php"};

 </script>
</body>
</html>
