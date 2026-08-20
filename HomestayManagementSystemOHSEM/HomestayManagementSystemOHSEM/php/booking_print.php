<?php
include('conn.php');
$bookingID = $_GET['bookingID_form'];
$sql = "SELECT * FROM booking
        JOIN homestay ON booking.houseID = homestay.houseID
        JOIN client ON booking.ic = client.ic WHERE bookingID = $bookingID";
$data = mysqli_query($connection, $sql);
$booking = mysqli_fetch_array($data);
$check_in = date_create($booking['check_in']);
$check_out = date_create($booking['check_out']);
$different = date_diff($check_in, $check_out);
$dayNum = $different->format("%a");
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="../css/list.css">
<body>
    <table>
        <caption>PAYMENT RECEIPT</caption>
        <tr>
            <th>Index</th> <th>Information</th>
        </tr>
        <tr>
            <td>IC No.</td> <td><?php echo $booking['ic']; ?></td>
        </tr>
        <tr>
            <td>Name</td> <td><?php echo $booking['clientName']; ?></td>
        </tr>
        <tr>
            <td>Phone No.</td> <td><?php echo $booking['phone']; ?></td>
        </tr>
        <tr>
            <td>Entry Date</td> <td><?php echo $booking['check_in']; ?></td>
        </tr>
        <tr>
            <td>Exit Date</td> <td><?php echo $booking['check_out']; ?></td>
        </tr>
        <tr>
            <td>Homestay</td> <td><?php echo $booking['houseName']; ?></td>
        </tr>
        <tr>
            <td>Price</td> <td><?php echo $booking['price']; ?></td>
        </tr>
        <tr>
            <td>Number of days</td> <td><?php echo $dayNum; ?></td>
        </tr>
        <tr>
            <td>Payment</td>
            <td>RM
            <?php
            $payment = $booking['price'] * $dayNum;
            echo number_format($payment, 2);
            ?>
            </td>
        </tr>
    </table>
    <button class="print" onclick="window.print()">Print</button>
</body>
</html>
