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
  <title>LOGIN</title>
  <link rel="stylesheet" type="text/css" href="adminlogin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body>
  <div class="hero">
    <div class="form-box">
      <div class="button-box">
      <div id="title">ADMIN LOGIN</div><br><br>
      <div id="line">Please login to your account</div>
      <form id="login" class="input-group" action="adminlogin.php" method="post">
      <i id="ic" class="fa-solid fa-user"></i>
      <input type="text" class="input-field" name="username" id="username" value="<?php if(isset($_POST['username'])) echo $_POST['username'];?>" placeholder="UserName" required>
      <span class="eye1" onclick="myFunction()">
      <i id="hide1" class="fa-solid fa-eye"></i>
      <i id="hide2" class="fa-solid fa-eye-slash"></i>
      </span>
      <input type="Password" class="input-field" name="password" id="password" value="<?php if(isset($_POST['password'])) echo $_POST['password'];?>" placeholder="Enter Password" required>
      <input type="checkbox" class="check-box" required><span>I'm not a robot</span><br>
      <button type="submit" class="submit-btn" name="Submit">LOGIN</button><br><br>
      <a href="adminsignup.php" id="sign">New Registration?</a>
      <a href="Fgtpass.html" id="fgt">Forgot  Password</a><br>
      <a href="homepage.html" id="bk">Back</a>
      </form>
    </div>
    </div>
  </div>
  <script>
    function myFunction(){
      var a = document.getElementById("password");
      var b = document.getElementById("hide1");
      var c = document.getElementById("hide2");

      if (a.type==="password"){
        a.type = "text";
        b.style.display = "block";
        c.style.display = "none";
      }
      else{
        a.type = "Password";
        b.style.display = "none";
        c.style.display = "block";
      }
    }
</script>
</body>
</html>

<?php
    if(isset($_POST['Submit']))
    {
      $con = mysqli_connect($host, $username, $password)or die("cannot connect");

      mysqli_select_db($con, $db_name)or die("Cannot Select DB");

      $username=$_POST['username'];
      $password=$_POST['password'];

      if($username!='' && $password!='')
      {
        $sql="SELECT * FROM $tbl_name WHERE username='$username' and password='$password'";
        $result=mysqli_query($con, $sql);
        $count=mysqli_num_rows($result);

        if($count==1)
        {
          header("location: ./adminpage.php");
        }
        else
        {
          echo "Invalid Username or Password";
        }
       }
        mysqli_close($con);
}
?>