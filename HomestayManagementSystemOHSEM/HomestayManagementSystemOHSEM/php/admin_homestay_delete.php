<?php
include("conn.php");

if (isset($_GET['houseID'])) {
    $houseID = $_GET['houseID'];
    $sql = "DELETE FROM homestay WHERE houseID = '$houseID'";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "<script>alert('Homestay has been removed successfully');</script>";
    } else {
        echo "<script>alert('Homestay failed to be removed');</script>";
    }
    echo "<script>window.location='admin_homestay_list.php';</script>";
} else {
    echo "<script>window.location='admin_homestay_list.php';</script>";
}
