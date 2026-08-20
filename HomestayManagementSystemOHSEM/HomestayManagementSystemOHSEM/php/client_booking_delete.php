<?php
include('conn.php');
$bookingID = $_GET['bookingID_form'];
$sql = "DELETE FROM booking WHERE bookingID = $bookingID";
$result = mysqli_query($connection, $sql);
if ($result)
    echo "<script>alert('Booking cancelled.')</script>";
 else 
    echo "<script>alert('Fail to cancel booking.')</script>";
echo "<script>window.location='client_booking_list.php'</script>";
?>
