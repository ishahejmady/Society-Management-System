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


 <!--          <div class="home-content">
             <input type="button" value="Enter Staff Record" name="enter" class="enter">
        <input type="button" name="view" value="View Staff Details" class="view">
          <div class="overview-boxes">
        
        <div class="box">
          <div class="right-side">
            <h1><b><u>Booking Details</u></b></h1>
            <form id="register" class="input-group" method="get" action="<?php echo $_SERVER['PHP_SELF'];?>">
            <table>
              <tr><td><br></td></tr>
      <tr><td>Fisrt Name<td>
            <input type="text" name="fname" class="input-field" placeholder="Name" required></td></td></tr>
      <tr><td>Phone Number<td>
            <input type="text" name="phno" class="input-field" placeholder="Phone Number" required></td></td></tr>
      <tr><td>Address<td>
            <textarea name="add" placeholder="Enter Address" required></textarea></td></td></tr>
      <tr><td>Booked From<td>
            <input type="datetime-local" class="input-field" placeholder="Booked From" required></td></td></tr>
      <tr><td>Booked Till<td>
            <input type="datetime-local" class="input-field" placeholder="Booked Till" required></td></td></tr>
      <tr><td>Rent<td>
            <input type="text" class="input-field" name="rent" placeholder="Enter Rent Amount" required></td></td></tr>
      <tr><td><br></td></tr></table>
      <center><button type="submit" name="sub" class="submit-btn">Sign Up</button></center>
    </form>   
          </div>
    </div>
  </div>
</div> -->

      <div class="home-content">
        
         <input type="button" value="Enter Staff Record" name="enter" class="enter">
        <input type="button" id="view" value="View Staff Details" class="view"><br>
        <div class="overview-boxes">
        <div class="box">
          <div class="entry"> <form id="staf" class="input-group" method="get" action="<?php echo $_SERVER['PHP_SELF'];?>">
           
            <table>
             <tr><td>          
             First Name<td><input type="text" name="fname"></td></td></tr>
             <tr><td>          
             Last Name<td><input type="text" name="lname"></td></td></tr>
             <tr><td>Phone Number<td><input type="text" name="sphno"></td></td></tr>
             <tr><td>Date of Birth<td><input type="date" name="dob"></td></td></tr>
             <tr><td>Address<td><textarea name="add"></textarea></td></td></tr>
             <tr><td>Salary<td><input type="text" name="qua"></td></td></tr>
             <tr><td>Aadhar Number<td><input type="text" name="aadhar"></td></td></tr>
             <tr><td>Category<td><Select name="cat">
             <option value="" disabled selected hidden>Choose Catgeory</option>
             <option>Security
             <option>Garderner
             <option>House Keeping
             <option>Electrician
             <option>Gym Trainer
             <option>Receptionist
             </Select></td></td></tr>
             <tr><td><br></td></tr>
             <tr><td><u><b>Bank Details</b></u></td></tr>
             <tr><td>Bank Name<td><input type="text" name="bname"></td></td></tr>
             <tr><td>Bank Account Number<td><input type="text" name="bno"></td></td></tr>
             <tr><td>IFSC Code<td><input type="text" name="bcode"></td></td></tr>
             <tr><td><br></td></tr>
           </table>
       <center><input type="submit" class="insert-btn" name="insert" value="Insert Record"></center>
           </div>
       </form>
      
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

       document.getElementById('staf').onclick= function(){
        location.href= "staff.php"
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