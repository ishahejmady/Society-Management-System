<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visitor</title>
    <link rel="stylesheet" href="visitorpage.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
       <!-- <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'>
       </script> -->
    <style>
table{
  width: 100%;
}
</style>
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
          <a href="#" class="active">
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
        <span class="dashboard">Visitor</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

      <div class="home-content">
        <div class="overview-boxes">
        <form action="#">
        <div class="box">
          <div class="right-side">
              <div class="box1">
            <div class="box1title">From</div> 
            <input type="datetime-local" name="from" class="dtbox" value="<?php if(isset($_GET['from'])) { echo $_GET['from'];} ?>"></div>
            <div class="box2">  
            <div class="box2title">To</div> 
            <input type="datetime-local" name="to" class="dtbox" value="<?php if(isset($_GET['to'])) { echo $_GET['to'];} ?>"><br></div>
            <input type="submit" name="search" class="search-bt" value="Search">



         <table cellpadding="25" cellspacing="20" ALIGN="CENTER" >
            <tr>
                <th>Visitor Type</th>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Address</th>
                <th>Building No</th>
                <th>Flat No</th>
                <th>Vehicle Number</th>
                <th>Entry Time</th>
            </tr>

            <!-- PHP CODE TO FETCH DATA FROM ROWS -->
<?php
$user = 'root';
$password = 'isha';
$database = 'society_management';
$servername='localhost';
$mysqli = new mysqli($servername, $user,
                $password, $database);
 
// Checking for connections
if ($mysqli->connect_error) {
    die('Connect Error (' .
    $mysqli->connect_errno . ') '.
    $mysqli->connect_error);
}
 

if(isset($_GET['search'])) {
  $from=$_GET['from'];
  $to=$_GET['to'];
  
$sql = "SELECT * FROM visitor_entry where vtime between '$from' and '$to'";
$result=mysqli_query($mysqli,$sql);
mysqli_num_rows($result);
if(mysqli_num_rows($result)== 0)
{
  echo "No record found";
}else {
/*$result = $mysqli->query($sql);
$mysqli->close();*/
                // while($rows=mysqli_fetch_array($sql))
                foreach($result as $rows)
                {
            ?>
            <tr>
                <!-- FETCHING DATA FROM EACH
                    ROW OF EVERY COLUMN -->
                <td><?php echo $rows['vistype'];?></td>
                <td><?php echo $rows['visname'];?></td>
                <td><?php echo $rows['phno'];?></td>
                <td><?php echo $rows['addr'];?></td>
                <td><?php echo $rows['build_no'];?></td>
                <td><?php echo $rows['flat_no'];?></td>
                <td><?php echo $rows['vehno'];?></td>
                <td><?php echo $rows['vtime'];?></td>
            </tr>
            <?php
                }
                  }
                }
            ?>
        </table>
 
</div>
</div>
</div>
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

      document.getElementById('mainten').onclick= function(){
        location.href= "mainten.php"};

      document.getElementById('notice').onclick= function(){
        location.href= "notice.php"};
  
      document.getElementById('dash').onclick= function(){
        location.href= "adminpage.php"};

      document.getElementById('logout').onclick= function(){
        location.href= "adminlogin.php"}

      document.getElementById('secsign').onclick= function(){
        location.href= "security_signup.php"};

      document.getElementById('exp').onclick= function(){
        location.href= "expenses.php"};


 </script>
</body>
</html>

