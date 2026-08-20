<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('LOCATION: clientlogin.php');
    die();
}

include('conn.php');
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/list.css">
    <title>Homestay List</title>
</head>

<body>
    <table>
        <caption>AVAILABLE HOMESTAY</caption>
        <tr>
            <th>House ID</th>
            <th>Homestay Name</th>
            <th>Price/day</th>
            <th></th>
        </tr>

        <?php
        // Query to fetch homestay data
        $sql = "SELECT * FROM homestay";
        $data = mysqli_query($connection, $sql);

        // Check if any data is returned
        if (mysqli_num_rows($data) > 0) {
            // Loop through each row of data
            while ($homestay = mysqli_fetch_assoc($data)) {
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($homestay['houseID']); ?></td>
                    <td><?php echo htmlspecialchars($homestay['houseName']); ?></td>
                    <td>RM <?php echo htmlspecialchars($homestay['price']); ?></td>
                    <td>
                        <a href="client_booking_insert.php?houseID=<?php echo htmlspecialchars($homestay['houseID']); ?>&houseName=<?php echo htmlspecialchars($homestay['houseName']); ?>">
                            Book
                        </a>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='4'>Sorry, no homestay currently availble.</td></tr>";
        }

        // Free the result set
        mysqli_free_result($data);

        // Close the connection
        mysqli_close($connection);
        ?>
    </table>
</body>

</html>