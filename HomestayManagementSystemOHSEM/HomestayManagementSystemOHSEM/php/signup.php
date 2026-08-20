<?php
$name = $_POST['name_form'];
$username = $_POST['username_form'];
$ic = $_POST['ic_form'];
$email = $_POST['email_form'];
$phone = $_POST['phone_form'];
$password = $_POST['password_form'];

$con = mysqli_connect("localhost", "root", "");
if (!$con) {
    die("FAILED" . mysql_error());
}
mysqli_select_db($con, "homestaydb");
$sql = "INSERT INTO client(name, ic, username, email, phone, password) VALUES
  ('$name','$ic','$username','$email','$phone','$password')";

$qry = mysqli_query($con, $sql);

echo "<script>alert('Signed Up Sucessfully')</script>";
echo "<script>window.location='clientlogin.php'</script>";
?>