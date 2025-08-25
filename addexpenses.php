<?php
$host='localhost';
$username = 'root';
$password = 'isha';
$database = 'society_management';
$tbl_name="expenses";
?>
<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Expenditure</title>
    <link rel="stylesheet" href="addexpenses.css">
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
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method=POST>
        <div class="overview-boxes">
        
        <div class="box">
          <div class="right-side">
            <!-- Salary<input type="text" name="sal"><br>
            Lift Maintenence <input type="text" name="lift"><br>
            Water Bill <input type="text" name="water"><br>
            Electricity Bill <input type="text" name="elec"><br>
            Gym Maintenence <input type="text" name="gym"><br>
            <input type="submit" name="tot" value="Calculate Total Expenses"><br>
            <?php
            $total="";
if(isset($_POST['tot']))
         {
           $sal=$_POST['sal'];
           $lift=$_POST['lift'];
           $water=$_POST['water'];
           $elec=$_POST['elec'];
           $gym=$_POST['gym'];
           $total=$sal+$lift+$water+$elec+$gym;

         }

?>
            Calculated Total <input type="text" value="<?php echo "$total"; ?>"> <br> -->
     <div class="dt">Date:</div> 
     <input type="date" name="date" class="idt"><br>
     <div class="te">Type of expense:</div>
     <select name="extype" class="ste">
      <option value="" disabled selected hidden>Select Expense Type:</option>
      <option>Salary</option>
      <option>Water Bill</option>
      <option>Lift Maintenence</option>
      <option>Electricity Bill</option>
      <option>Miscellaneous Expenses</option></select>
        <br>
     <div class="am">Amount</div>
     <input type="text" name="amt" class="amt"><br>
     <input type="submit" name="exp" class="exp" value="Add expense"> 
     <?php
     if (isset($_POST['exp'])) {
      $date=$_POST['date'];
      $extype=$_POST['extype'];
      $amt=$_POST['amt'];
      $conn=mysqli_connect($host,$username,$password,$database);
      $sql="INSERT INTO $tbl_name(exp_date,type,amount) values('$date','$extype','$amt')";
      if(mysqli_query($conn,$sql))
      echo "Expense Added";
      else
      echo "Not Added";
}
     
     ?>   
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

       document.getElementById('visitor').onclick= function(){
        location.href= "visitorpage.php"};

      document.getElementById('exp').onclick= function(){
        location.href= "expenses.php"};


 </script>
</body>
</html>

