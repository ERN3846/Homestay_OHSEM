<?php
include('conn.php');
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/list.css">
    <title>Client List</title>
</head>

<body>
    <table>
        <caption>CLIENT LIST</caption>
        <tr>
            <th>Bil</th>
            <th>IC No.</th>
            <th>Name</th>
            <th>Phone No.</th>
            <th>Email Address</th>
            <th>Operation</th>
        </tr>
        <?php
        $sql = "select * from client order by name ASC";
        $data = mysqli_query($connection, $sql);
        $bil = 1;

        if (mysqli_num_rows($data) > 0) {
            // Loop through each row of data
            while ($client = mysqli_fetch_assoc($data)) {
        ?>
                <tr>
                    <td><?php echo $bil; ?></td>
                    <td><?php echo $client['ic']; ?></td>
                    <td><?php echo $client['name']; ?></td>
                    <td><?php echo $client['phone']; ?></td>
                    <td><?php echo $client['email']; ?></td>
                    <td>
                        <a href="admin_client_update.php?ic=<?php echo $client['ic']; ?>">
                            <img src="../img/update.png">
                        </a>
                        <a href="admin_client_delete.php?ic=<?php echo $client['ic']; ?>">
                            <img src="../img/delete.png">
                        </a>
                    </td>
                </tr>
        <?php $bil = $bil + 1;
            }
        } else {
            echo "<tr><td colspan='6'>No client found.</td></tr>";
        }

        // Free the result set
        mysqli_free_result($data);

        // Close the connection
        mysqli_close($connection); ?>

    </table>
</body>

</html>