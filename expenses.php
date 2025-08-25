<?php
$host='localhost';
$username = 'root';
$password = 'isha';
$database = 'society_management';
$tbl_name="expenses";
$user = 'root';

$mysqli = new mysqli($host, $user,
                $password, $database);
 
// Checking for connections
if ($mysqli->connect_error) {
    die('Connect Error (' .
    $mysqli->connect_errno . ') '.
    $mysqli->connect_error);
}

?>
<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Expenditure</title>
    <link rel="stylesheet" href="expenses.css">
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
          <a href="#" class="active">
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
        <span class="dashboard">Expenditure</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

      <div class="home-content">
        <form action="addexpenses.php">
          <input type="submit" name="addexp" id="addexp" class="addex"value="+ Add Expenses"></form>
          <form action="#">
        <div class="overview-boxes">
        <div class="box">
          <div class="right-side">
           <div class=frm>FROM:</div>
           <input type="date" name="from" class="stdt">
           <div class="frm2">TO:</div>
           <input type="date" name="to" class="endt">
           <button type="submit" name="search" id="search" class="srch">Search</button>

           <table cellpadding="30" cellspacing="30" ALIGN="CENTER" >
            <tr>
                <th>Date</th>
                <th>Expense Type</th>
                <th>Amount</th>
            </tr>
          
           <?php


if(isset($_GET['search'])) {
  $from=$_GET['from'];
  $to=$_GET['to'];
  
$sql = "SELECT * FROM expenses where exp_date between '$from' and '$to'";
$sql2= "SELECT SUM(amount) as total FROM expenses where exp_date between '$from' and '$to'";
$result=mysqli_query($mysqli,$sql);
mysqli_num_rows($result);
if(mysqli_num_rows($result)== 0)
{
  echo "No record found";
}else {

                foreach($result as $rows)
                {
            ?>
            <tr>
                <!-- FETCHING DATA FROM EACH
                    ROW OF EVERY COLUMN -->
                <td><?php echo $rows['exp_date'];?></td>
                <td><?php echo $rows['type'];?></td>
                <td><?php echo $rows['amount'];?></td>
            </tr>
            <?php
                }
                  }
              $result2=mysqli_query($mysqli,$sql2);
             
              $row = mysqli_fetch_assoc($result2); 
              $sum = $row['total'];
             ?>
                <br><div class="ta">Total Amount</div>
                <input type="text" name="tota" class="tota" value="<?php echo "$sum";?>">
              <?php 
            }?>
        </table>
 
</div>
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
        location.href= "staff.php"};
    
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

       document.getElementById('visitor').onclick= function(){
        location.href= "visitorpage.php"};

      document.getElementById('addexp').onclick= function(){
        location.href= "addexpenses.php"};


 </script>
</body>
</html>

