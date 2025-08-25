<?php
$servername="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$conn = mysqli_connect($servername, $username, $password) or die("Cannot Connect");
  mysqli_select_db($conn,$db_name) or die("Cannot select the database $db_name");
?>
<?php
$sql="select * from visitor_entry";
$result =mysqli_query($conn,$sql);

$count=mysqli_num_rows($result);

?>
<?php
$staffsql="select * from staff";
$result =mysqli_query($conn,$staffsql);

$staffcount=mysqli_num_rows($result);
?>
<?php
$flatsql="select * from owner";
$result =mysqli_query($conn,$flatsql);

$flatcount=mysqli_num_rows($result);
?>

<?php
$expsql="select sum(amount) as total from expenses";
$exresult =mysqli_query($conn,$expsql);
$row = mysqli_fetch_assoc($exresult); 
$sum = $row['total'];
?>

<?php
$msql="select sum(amount) as mtotal from maintenence where status='paid'";
$mresult =mysqli_query($conn,$msql);
$row = mysqli_fetch_assoc($mresult); 
$msum = $row['mtotal'];
?>

<?php
$dsql="select sum(amount) as dtotal from maintenence where status='pending'";
$dresult =mysqli_query($conn,$dsql);
$row = mysqli_fetch_assoc($dresult); 
$dsum = $row['dtotal'];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">

    <link rel="stylesheet" href="adminpage.css">

    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
          <a href="#" class="active">
            <i class='bx bx-grid-alt' ></i>
            <span class="links_name">Dashboard</span>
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
        <span class="dashboard">Dashboard</span>
      </div>
      
      <div class="profile-details">
        <!--<img src="images/profile.jpg" alt="">-->
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

    <div class="home-content">
      <div class="overview-boxes">
        
        <div class="box">
          <div class="right-side">
            <div class="box-topic2">Total Visitors</div>
            <div class="number"><?php echo $count
              ?></div>
          </div>
        </div>

        <div class="box">
          <div class="right-side">
            <div class="box-topic2">Total Flats</div>
            <div class="number"><?php echo $flatcount
              ?></div>
          </div>
        </div>

        <div class="box">
          <div class="right-side">
            <div class="box-topic2">Total Staff</div>
            <div class="number"><?php echo $staffcount
              ?></div>
            </div>   
        </div>


        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Cash in Hand</div>
            <div class="number"><?php echo $msum
              ?></div>
          </div>    
        </div>

        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Maintenence Due</div>
            <div class="number"><?php echo $dsum
              ?></div>
          </div>    
        </div>

        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Total Expenses</div>
            <div class="number"><?php echo $sum
              ?></div>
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
        location.href= "staff.php";
      };
    
      document.getElementById('flat').onclick= function(){
        location.href= "flat.php"};

      document.getElementById('mainten').onclick= function(){
        location.href= "mainten.php"};

      document.getElementById('visitor').onclick= function(){
        location.href= "visitorpage.php"};
  
      document.getElementById('notice').onclick= function(){
        location.href= "notice.php"};

      document.getElementById('logout').onclick= function(){
        location.href= "adminlogin.php"};

      document.getElementById('secsign').onclick= function(){
        location.href= "security_signup.php"};

      document.getElementById('exp').onclick= function(){
        location.href= "expenses.php"};

 </script>

</body>
</html>
