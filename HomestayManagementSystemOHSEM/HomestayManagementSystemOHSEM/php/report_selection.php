<?php
include('conn.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/list.css">
    <title>Report Selection</title>
</head>

<body>
    <form action="report_print.php" method="post">
        <table>
            <caption>REPORT SELECTION</caption>
            <tr>
                <th>Homestay</th>
                <th>Month</th>
                <th>Report Type</th>
            </tr>
            <tr>
                <td>
                    <select name="houseID">
                        <?php
                        // Populate homestay options from database query
                        $sql = "SELECT * FROM homestay";
                        $data = mysqli_query($connection, $sql);
                        while ($homestay = mysqli_fetch_array($data)) {
                            echo "<option value='$homestay[houseID]'>$homestay[houseName]</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <select name="month">
                        <?php
                        // Populate month options
                        $months = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
                        for ($i = 0; $i < 12; $i++) {
                            $m = $i + 1;
                            echo "<option value='$m'>$months[$i]</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <select name="choice">
                        <option value="1">All Homestay All Month</option>
                        <option value="2">Follow Homestay</option>
                        <option value="3">Follow Month</option>
                        <option value="4">Follow Homestay and Month</option>
                    </select>
                </td>
            </tr>
        </table>
        <button class="display" type="submit">Display Full Report</button>
    </form>
</body>

</html>