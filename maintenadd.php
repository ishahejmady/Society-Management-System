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
	<title>Maintenence</title>
    <link rel="stylesheet" href="mainten.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
       <!-- <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'>
       </script> -->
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
          <a href="#">
            <i class='bx bx-list-ul' ></i>
            <span class="links_name" id="flat">Flat</span>
          </a>
        </li>

        <li>
          <a href="#" class="active">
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
        <span class="dashboard">Maintenence</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

      <div class="home-content">
        <form action="#" method="post">
        <div class="overview-boxes">
        <div class="box">
          <div class="entry"> 
          Date: <input type="date" name="mdate"><br>
          Building Name:  <select name="buildname">
              <option value="" disabled selected hidden> Select Building Name</option>
              <option>A</option>
              <option>B</option>
              <option>C</option>
              <option>D</option>
            </select>
            <br>
            Select Flat No.: 
            <select name="flno">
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
            </select><br>
            Owner Name: <input type="text" name="owname"><br>
            Amount: <input type="text" name="amt"><br>
            Month: <select name="mon">
              <option value="" disabled selected hidden>Select Month</option>
              <option>January</option>
              <option>February</option>
              <option>March</option>
              <option>April</option>
              <option>May</option>
              <option>June</option>
              <option>July</option>
              <option>August</option>
              <option>September</option>
              <option>October</option>
              <option>November</option>
              <option>December</option>
              </select><br>
            Year: <input type="text" name="year"><br>
            Status: <input type="radio" name="stat" value="Paid">Paid</input>
            <input type="radio" name="stat" value="Pending">Pending</input><br>
            <input type="submit" name="msubmit" class="submit-btn">
        </div>
      </div>
    </div>

    </form>
      </div>
    <?php
     if (isset($_POST['msubmit'])){
      $mdate=$_POST['mdate'];
      $buildname=$_POST['buildname'];
      $flno=$_POST['flno'];
      $owname=$_POST['owname'];
      $amt=$_POST['amt'];
      $mon=$_POST['mon'];
      $year=$_POST['year'];
      $stat=$_POST['stat'];
      $conn=mysqli_connect($host,$username,$password,$db_name);
      $sql="INSERT INTO maintenence(mdate,build_name,flat_no,oname,amount,mmonth,myear,status) values ('$mdate','$buildname','$flno','$owname','$amt','$mon','$year','$stat')";
      if(mysqli_query($conn,$sql)){
      echo "Maintenence Added";
      } else {
      echo "Not Added";} }?> 
    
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
    
      document.getElementById('flat').onclick= function(){
        location.href= "flat.php"};

      document.getElementById('notice').onclick= function(){
        location.href= "notice.php"};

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

      document.getElementById('mainten').onclick= function(){
        location.href= "mainten.php"};

 </script>
</body>
</html>