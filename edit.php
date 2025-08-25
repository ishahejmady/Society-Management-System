<?php
	include('conn.php');
	$id=$_GET['id'];
	$query=mysqli_query($conn,"select * from `staff` where sid='$id'");
	$row=mysqli_fetch_array($query);
?>
<?php
session_start();
$host='localhost';
$username = 'root';
$password = 'isha';
$db_name = 'society_management';
$tbl_name= 'staff';
?>
<html>
<head lang="en" dir="ltr">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Staff</title>
    <link rel="stylesheet" href="viewstaff.css">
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
            <span class="links_name" id="secsign">Security Signin</span>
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
        
         <input type="button" value="Enter Staff Record" id="enter" class="enter">
        <input type="button" id="view" value="View Staff Details" class="view"><br>
        <div class="overview-boxes">
        <div class="box">
          <div class="entry"> 
	<form method="POST" action="update.php?id=<?php echo $id; ?>">
		<table>
		<tr><td>Firstname:<td><input type="text" value="<?php echo $row['firstname']; ?>" name="fname"><br></td></td></tr>
		<tr><td>Lastname:<td><input type="text" value="<?php echo $row['lastname']; ?>" name="lname"><br></td></td></tr>
		<tr><td>Phone Number:<td><input type="text" name="sphno" value="<?php echo $row['phoneno']; ?>"><br></td></td></tr>
        <tr><td>Date of Birth:<td><input type="date" name="dob" value="<?php echo $row['dob']; ?>"><br></td></td></tr>
        <tr><td>Address:<td><input type="textarea" name="addr" value="<?php echo $row['address']; ?>"></input><br></td></td></tr>
        <tr><td>Salary:<td><input type="text" name="qua" value="<?php echo $row['quali']; ?>"><br></td></td></tr>
        <tr><td>Aadhar Number:<td><input type="text" name="aadhar" value="<?php echo $row['aadhar']; ?>"><br></td></td></tr>
        <tr><td>Category:<td><input name="cat" value="<?php echo $row['category']; ?>"></td></td></tr>
        <tr><td><br></td></tr>
        <tr><td><br></td></tr>

        <tr><td><b><u>Bank Details</u></b><br></td></tr>
        <tr><td>Bank Name:<td><input type="text" name="bname" value="<?php echo $row['bname']; ?>"><br></td></td></tr>
        <tr><td>Bank Account Number:<td><input type="text" name="bno" value="<?php echo $row['bankno']; ?>"></td></td></tr>
        <tr><td>IFSC Code:<td><input type="text" name="bcode" value="<?php echo $row['code']; ?>"><br></td></td></tr>
        <tr><td><br></td></tr>
    </table>
		<center><input type="submit" name="submit" class="submit-btn">
		
	</form>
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
