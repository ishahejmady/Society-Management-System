<?php
session_start();
$host='localhost';
$username = 'root';
$password = 'isha';
$db_name = 'society_management';
$tbl_name= 'staff';
$conn = mysqli_connect($host, $username, $password) or die("Cannot Connect");
  mysqli_select_db($conn,$db_name) or die("Cannot select the database $db_name");

$secsql="select * from staff where category='security'";
$result =mysqli_query($conn,$secsql);
$seccount=mysqli_num_rows($result);


$recepsql="select * from staff where category='receptionist'";
$result =mysqli_query($conn,$recepsql);
$recepcount=mysqli_num_rows($result);

$elecsql="select * from staff where category='electrician'";
$result =mysqli_query($conn,$elecsql);
$eleccount=mysqli_num_rows($result);

$housesql="select * from staff where category='house keeping'";
$result =mysqli_query($conn,$housesql);
$housecount=mysqli_num_rows($result);

$gymsql="select * from staff where category='gym trainer'";
$result =mysqli_query($conn,$gymsql);
$gymcount=mysqli_num_rows($result);

$gardensql="select * from staff where category='garderner'";
$result =mysqli_query($conn,$gardensql);
$gardencount=mysqli_num_rows($result);
?>

<html>
<head lang="en" dir="ltr">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Staff</title>
    <link rel="stylesheet" href="staff.css">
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
          <a href="#" class="active">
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
        <span class="dashboard">Staff</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>


      <div class="home-content">
        <form action="#">
         <input type="button" value="Enter Staff Record" id="enter" class="enter">
        <input type="button" id="view" value="View Staff Details" class="view"><br>

        <div class="overview-boxes">

        <div class="box">
          <div class="right-side">
            <div class="box-topic">Total Security</div>
            <div class="number"><?php echo "0", $seccount
              ?></div>
            </div>   
        </div>

        <div class="box">
          <div class="right-side">
            <div class="box-topic">Total Receptionist</div>
            <div class="number"><?php echo "0", $recepcount
              ?></div>
            </div>   
        </div>


        <div class="box">
          <div class="right-side">
            <div class="box-topic">Total Electricians </div>
            <div class="number"><?php echo "0", $eleccount
              ?></div>
            </div>   
        </div>

        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Total House Keeping </div>
            <div class="number"><?php echo "0", $housecount
              ?></div>
            </div>   
        </div>

        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Total Gardener </div>
            <div class="number"><?php echo "0", $gardencount
              ?></div>
            </div>   
        </div>

        <div class="box2">
          <div class="right-side">
            <div class="box-topic">Total Gym Trainer </div>
            <div class="number"><?php echo "0", $gymcount
              ?></div>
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


      document.getElementById('dash').onclick= function(){
        location.href= "adminpage.php"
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

      document.getElementById('view').onclick= function(){
        location.href= "viewstaff.php"};

      document.getElementById('enter').onclick= function(){
        location.href= "enterstaff.php"};

 </script>
</body>
</html>

<?php
if(isset($_GET['insert']))
{
$fname=$_GET['fname'];
$lname=$_GET['lname'];
$sphno=$_GET['sphno'];
$dob=$_GET['dob'];
$add=$_GET['add'];
$qua=$_GET['qua'];
$aadhar=$_GET['aadhar'];
$cat=$_GET['cat'];
$bname=$_GET['bname'];
$bno=$_GET['bno'];
$bcode=$_GET['bcode'];
$conn=mysqli_connect($host,$username,$password,$db_name);
$sql="INSERT INTO $tbl_name(firstname,lastname,phoneno,dob,address,quali,aadhar,category,bname,bankno,code) values('$fname','$lname','$sphno','$dob','$add','$qua','$aadhar','$cat','$bname','$bno','$bcode')";
if(mysqli_query($conn,$sql))
echo "Record Inserted";
else
echo "Not Done";
}
?>