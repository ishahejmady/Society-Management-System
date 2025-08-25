<?php
session_start();
$host="localhost";
$username="root";
$password="isha";
$db_name="society_management";
$tbl_name="admin_login";
?>

<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" type="text/css" href="adminlogin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
  </head>
  <body>
    <div class="hero">
      <div class="form-box">
        <div class="button-box">
        <div id="title1">SIGN UP</div>
        <form id="register" class="input-group1">
          <i id="sus" class="fa-solid fa-user"></i>
            <input type="text" name="uname" class="input-field" placeholder="User Name" required>
            <i id="sev" class="fa-solid fa-envelope"></i>
            <input type="text" name="email" class="input-field" placeholder="Email Id" required>
            <input type="Password" name="pass" id="pass" class="input-field" placeholder="Enter Password" required>
            <span class="eye2" onclick="myFunction1()">
            <i id="hide1" class="fa-solid fa-eye"></i>
            <i id="hide2" class="fa-solid fa-eye-slash"></i>
            </span>    
            <input type="Password" name="cpass" id="cpass" class="input-field" placeholder="Confirm Password" required><br><br><br>
            <span class="eye3" onclick="myFunction2()">
            <i id="hide1" class="fa-solid fa-eye"></i>
            <i id="hide2" class="fa-solid fa-eye-slash"></i>
            </span> 
            <button type="submit" name="sign" class="submit-btn">SIGN UP</button>
            
        </form>
     </div>
    </div>
    </div>
    <script>
    function myFunction1(){
      var d = document.getElementById("pass");
      var e = document.getElementById("hide1");
      var f = document.getElementById("hide2");

      if (d.type==="password"){
        d.type = "text";
        e.style.display = "block";
        f.style.display = "none";
      }
      else{
        d.type = "Password";
        e.style.display = "none";
        f.style.display = "block";
      }
    }

    function myFunction2(){
      var g = document.getElementById("cpass");
      var h = document.getElementById("hide1");
      var i = document.getElementById("hide2");

      if (g.type==="password"){
        g.type = "text";
        h.style.display = "block";
        i.style.display = "none";
      }
      else{
        g.type = "Password";
        h.style.display = "none";
        i.style.display = "block";
      }
    }
</script>
  </body>
  </html>

<?php
if(isset($_GET['sign']))
{
$uname=$_GET['uname'];
$email=$_GET['email'];
$pass=$_GET['pass'];
$conn=mysqli_connect($host,$username,$password,$db_name);
$sql="INSERT INTO $tbl_name values('$uname','$email','$pass')";
if(mysqli_query($conn,$sql))
echo "Successfully Signed-Up";
else              
echo "Not Done";
}
?>