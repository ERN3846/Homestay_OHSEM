<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('LOCATION: clientlogin.php');
    die();
}

include('conn.php');

$name = $_POST['name'];
$ic = $_POST['ic'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
$houseID = $_POST['houseID'];
$houseName = $_POST['houseName'];

$_SESSION['ic'] = $ic;
$_SESSION['check_in'] = $check_in;
$_SESSION['check_out'] = $check_out;
$_SESSION['houseID'] = $houseID;

$sql = "INSERT INTO booking VALUES (NULL, '$name','$check_in', '$check_out', '$houseName','$houseID', '$ic')";
$result = mysqli_query($connection, $sql);

if ($result) {
    echo "<script>alert('Booking successful!')</script>";
} else {
    echo "<script>alert('Booking unsuccessful, please select another date.')</script>";
}
echo "<script>window.location = 'client_booking_list.php'</script>";
?>