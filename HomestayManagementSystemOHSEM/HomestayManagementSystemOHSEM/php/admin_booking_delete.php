<?php
include('conn.php');
$bookingID = $_GET['bookingID_form'];
$sql = "DELETE FROM booking WHERE bookingID = $bookingID";
$result = mysqli_query($connection, $sql);
if ($result)
    echo "<script>alert('Client's booking removed')</script>";
 else 
    echo "<script>alert('Fail to delete client's booking')</script>";
echo "<script>window.location='admin_booking_list.php'</script>";
?>
