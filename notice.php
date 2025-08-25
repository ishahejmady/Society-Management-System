<?php
session_start();
$host="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="notice";
?>
<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Notice</title>
    <link rel="stylesheet" href="notice.css">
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
          <a href="#" class="active">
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
        <span class="dashboard">Notice</span>
      </div>
      
      <div class="profile-details">
        <span class="admin_name">Admin</span>
        <i class='bx bxs-user'></i>
      </div>
    </nav>

      <div class="home-content">
        <form id="not" class ="abc "method="get" action="<?php echo $_SERVER['PHP_SELF'];?>">
        <center><div class="one">Post Notice</div>
        <h4 class="small">You can post any society related notice from here...</h4></center>
        <div class="overview-boxes">
        <div class="box" >
        <div class="center">  
       <div class="box-topic">Notice Title</div>
        <input type="text" class="input-title" name="title" id="title" placeholder="Enter notice title" required>
        </div>
        </div>
        <div class="box-two" >
          <div class="center">  
         <div class="box-topic">Notice Content</div>
         <textarea input="text" class="input-content" name="content" required></textarea>
         </div>
         </div>
        </div>
        <center><button type="submit" class="submt-btn" name="submit">Post Notice</button>
          <button type="submit" class="submt-btn" name="clear">Clear Notice</button></center>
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


 </script>
</body>
</html>
<?php
if(isset($_GET['submit']))
{
$title=$_GET['title'];
$content=$_GET['content'];
$conn=mysqli_connect($host,$username,$password,$db_name);
$sql="INSERT INTO $tbl_name(title,content) values('$title','$content')";
if(mysqli_query($conn,$sql))
echo "Notice Posted";
else              
echo "Notice not posted";
}