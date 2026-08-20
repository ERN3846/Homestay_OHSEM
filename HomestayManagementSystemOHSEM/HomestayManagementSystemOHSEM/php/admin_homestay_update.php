<?php
include('conn.php');

if (isset($_POST['houseID'])) {
    $houseID = $_POST['houseID'];
    $houseName = $_POST['houseName'];
    $price = $_POST['price'];
    $sql = "UPDATE homestay SET houseName = '$houseName', price = '$price' WHERE houseID = '$houseID'";
    $result = mysqli_query($connection, $sql);

    if ($result)
        echo "<script>alert('Homestay updated!');</script>";
    else
        echo "<script>alert('Failed to update homestay');</script>";
    echo "<script>window.location.href='admin_homestay_list.php';</script>";
}

if (isset($_GET['houseID'])) {
    $houseID = $_GET['houseID'];
    $sql = "SELECT * FROM homestay WHERE houseID = '$houseID'";
    $result = mysqli_query($connection, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $homestay = mysqli_fetch_assoc($result);
        $houseName = $homestay['houseName'];
        $price = $homestay['price'];
    } else {
        echo "<script>alert('Homestay not found');</script>";
        echo "<script>window.location.href='admin_homestay_list.php';</script>";
    }
} else {
    echo "<script>window.location.href='admin_homestay_list.php';</script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/form.css">
    <title>Update Homestay</title>
</head>

<body>
    <h3 class="homestay">UPDATE HOMESTAY</h3>
    <form action="admin_homestay_update.php" method="post" class="homestay">
        <table>
            <tr>
                <td style="text-align: left;">House ID: </td>
                <td>
                    <input class="readonly" readonly type="text" name="houseID" value="<?php echo htmlspecialchars($houseID); ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Homestay Name: </td>
                <td>
                    <input type="text" name="houseName" value="<?php echo htmlspecialchars($houseName); ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Price: </td>
                <td>
                    <input type="text" name="price" value="<?php echo htmlspecialchars($price); ?>">
                </td>
            </tr>
        </table>
        <button style="padding: 7px 8px 7px 40px;" class="update" type="submit">Update</button>
    </form>
</body>

</html>