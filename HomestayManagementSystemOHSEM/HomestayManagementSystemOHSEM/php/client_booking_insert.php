<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('LOCATION: clientlogin.php');
    die();
}

include('conn.php');

if (isset($_GET['houseID']) && isset($_GET['houseName'])) {
    $houseName = $_GET['houseName'];
    $houseID = $_GET['houseID'];
}

$username = $_SESSION['login'];
$sql = "SELECT * FROM client WHERE username LIKE '$username'";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_array($result);
$name = $row['name'];
$ic = $row['ic'];
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/form.css">
    <title>Booking</title>

    <style>
        p {
            padding: 0px;
            margin: 5px;
            text-align: left;
        }

        tr {
            text-align: left;
        }
    </style>
</head>

<body>
    <h3 class="booking">Booking</h3>
    <form class="booking" action="booking.php" method="post">
        <table>
            <tr>
                <td>Homestay: </td>
                <td>
                    <input type="hidden" name="houseID" value="<?php echo $houseID ?>" />
                    <input type="hidden" name="houseName" value="<?php echo $houseName ?>" />
                    <p>
                        <?php
                        echo $houseName;
                        ?>
                    </p>
                </td>
            </tr>
            <tr>
                <td>Name: </td>
                <td>
                    <input type="hidden" name="name" value="<?php echo $name ?>" />
                    <p>
                        <?php
                        echo $name;
                        ?>
                    </p>
                </td>
            </tr>
            <tr>
                <td>IC Number: </td>
                <td>
                    <input type="hidden" name="ic" value="<?php echo $ic ?>" />
                    <p>
                        <?php
                        echo $ic;
                        ?>
                    </p>
                </td>
            </tr>
            <tr>
                <td>Check In: </td>
                <td><input type="date" name="check_in"></td>
            </tr>
            <tr>
                <td>Check Out: </td>
                <td><input type="date" name="check_out"></td>
            </tr>
        </table>
        <button class="booking" type="submit">Book</button>
    </form>
</body>

</html>