<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('LOCATION: clientlogin.php');
    die();
}

include('conn.php');

$username = $_SESSION['login'];
$sql = "SELECT * FROM client WHERE username LIKE '$username'";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_array($result);
$name = $row['name'];
$ic = $row['ic'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/menu.css">
</head>

<body>
    <p>Hello,<br><?php echo $name?>!<p>
    <h3>MAIN MENU</h3>
    <ul>
        <li> <a href="../home.html" target="content">Home</a></li>
        <li> <a href="client_profile.php?ic=<?php echo $ic; ?>" target="content">Profile</a></li>
        <li style="opacity: 0;"><a></a></li>
        <li> <a href="client_homestay_list.php" target="content">Book Homestay</a></li>
        <li> <a href="client_booking_list.php" target="content">Your Booking</a></li>
        <li style="opacity: 0;"><a></a></li>
        <li> <a href="logout.php" target="_top">Logout</a></li>
    </ul>
</body>

</html>