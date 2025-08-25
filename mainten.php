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
        <form action="#">
         <button type="button" id="add" class="add">+ Add Mainentance</button>
        <div class="overview-boxes">
        <div class="box">
         <div class="sm">SELECT Month:</div> 
              <select name="mon" class="mon">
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
          <div class="ey">Enter Year:</div> 
          <input type="text" name="year" class="year">
          <button type="submit" name="filter" class="filter">Search</button>
        </div>
      </div>

      <div class="overview-boxes">
  <div class="box">
    
    
      <?php
          if(isset($_GET['filter'])) {
          $mon=$_GET['mon'];
          $year=$_GET['year'];
          $sql = "SELECT * FROM maintenence where mmonth='$mon' and myear='$year'";
          $result=mysqli_query($conn,$sql);
          mysqli_num_rows($result);
 if(mysqli_num_rows($result)!= 0)
{
 
  foreach($result as $row)
                {
            ?>
            <table class="table" cellspacing="30" cellpadding="20">
      <thead>
        <th>Date</th>
        <th>Building Name</th>
        <th>Flat Number</th>
        <th>Owner Name</th>
        <th>Amount</th>
        <th>Month</th>
        <th>Year</th>
        <th>Status</th>
        
      </thead>
            <tr>
              <td><?php echo $row['mdate']; ?></td>
              <td><?php echo $row['build_name']; ?></td>
              <td><?php echo $row['flat_no']; ?></td>
              <td><?php echo $row['oname']; ?></td>
              <td><?php echo $row['amount']; ?></td>
              <td><?php echo $row['mmonth']; ?></td>
              <td><?php echo $row['myear']; ?></td>
              <td><?php echo $row['status']; ?></td>
              </tr>
</table>
  
    </center>
  <?php 
}
}}
  ?>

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

      document.getElementById('add').onclick= function(){
        location.href= "maintenadd.php"};  

 </script>
</body>
</html>