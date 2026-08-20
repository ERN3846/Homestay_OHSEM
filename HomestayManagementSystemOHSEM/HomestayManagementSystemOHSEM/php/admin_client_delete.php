<?php
include('conn.php');
$ic = $_GET['ic'];
$sql = "delete from client where ic ='$ic'";
$result = mysqli_query($connection, $sql);

if ($result)
   echo "<script>alert('Record deleted successfully')</script>";
else
   echo "<script>alert('Failed to delete record'</script>";
echo "<script>window.location='admin_client_list.php'</script>";
