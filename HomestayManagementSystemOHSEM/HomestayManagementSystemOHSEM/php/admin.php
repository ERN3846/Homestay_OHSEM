<?php
  session_start();
  echo isset($_SESSION['admin']);

  $username=$_POST['username_form'];
  $password=$_POST['password_form'];

  $con=mysqli_connect ("localhost", "root", "");
  mysqli_select_db ($con, "homestaydb");

  $sql="SELECT*FROM admin WHERE username = '$username' AND password = '$password'";
  $result = mysqli_query ($con, $sql);
  $row = mysqli_fetch_array ($result);

  if($row['username'] == $username && $row['password'] == $password)
  {
    $_SESSION['admin'] = true;
    header ('LOCATION: adminmenu.php');
  }
  else {
    echo "<script>alert('Login failed! Try login again.')</script>";
    echo "<script>window.location='adminlogin.php'</script>";
  }
?>
