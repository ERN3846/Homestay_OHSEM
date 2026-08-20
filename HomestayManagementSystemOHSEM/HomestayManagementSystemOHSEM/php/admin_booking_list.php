<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/list.css">
    <title>Booking List</title>
</head>

<body>
    <table>
        <caption>LIST OF BOOKING ROOM STATUS</caption>
        <tr>
            <th>Bil</th>
            <th>Homestay</th>
            <th>Entry Date</th>
            <th>Exit Date</th>
            <th>Total Days</th>
            <th>Name</th>
            <th>Operation</th>
        </tr>
        <?php
        // Setting date and time based on zone
        date_default_timezone_set("Asia/Kuala_Lumpur");
        include('conn.php');
        $bil = 1;

        // Combine all tables
        $sql = "SELECT * FROM booking
                JOIN homestay ON booking.houseID = homestay.houseID
                JOIN client ON booking.ic = client.ic";
        $data = mysqli_query($connection, $sql);

        if (mysqli_num_rows($data) > 0) {
            while ($booking = mysqli_fetch_array($data)) {
                $check_in = date_create($booking['check_in']);
                $check_out = date_create($booking['check_out']);
                $different = date_diff($check_in, $check_out);
                $dayNum = $different->format("%a"); // Find total days
        ?>
                <tr>
                    <td><?php echo $bil; ?></td>
                    <td><?php echo $booking['houseName']; ?></td>
                    <td><?php echo date("d/m/y", strtotime($booking['check_in'])); ?></td>
                    <td><?php echo date("d/m/y", strtotime($booking['check_out'])); ?></td>
                    <td><?php echo $different->format("%a"); ?></td>
                    <td><?php echo $booking['name']; ?></td>
                    <td>
                        <a href="admin_booking_delete.php?bookingID_form=<?php echo $booking['bookingID']; ?>">
                            <img src="../img/delete.png" alt="Delete">
                        </a>
                        <a href="booking_print.php?bookingID_form=<?php echo $booking['bookingID']; ?>">
                            <img src="../img/printer.png" alt="Print">
                        </a>
                    </td>
                </tr>
            <?php
                $bil++;
            } // while
        } else {
            ?>
            <tr>
                <td colspan="7" style="text-align:center;">No Booking Found</td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>