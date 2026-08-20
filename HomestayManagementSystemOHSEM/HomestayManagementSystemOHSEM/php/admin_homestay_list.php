<?php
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
        <caption>HOMESTAY LIST</caption>
        <tr>
            <th>House ID</th>
            <th>Homestay Name</th>
            <th>Price/day</th>
            <th>Operation</th>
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
                    <td><?php echo $homestay['houseID']; ?></td>
                    <td><?php echo $homestay['houseName']; ?></td>
                    <td>RM <?php echo $homestay['price']; ?></td>
                    <td>
                        <a href="admin_homestay_update.php?houseID=<?php echo $homestay['houseID']; ?>">
                            <img src="../img/update.png">
                        </a>
                        <a href="admin_homestay_delete.php?houseID=<?php echo $homestay['houseID']; ?>">
                            <img src="../img/delete.png">
                        </a>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='4'>No homestay found.</td></tr>";
        }

        // Free the result set
        mysqli_free_result($data);

        // Close the connection
        mysqli_close($connection);
        ?>
    </table>
</body>

</html>