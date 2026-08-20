<?php
include('conn.php');
if (isset($_POST['houseName'])) {
    $houseID = $_POST['houseID'];
    $houseName = $_POST['houseName'];
    $price = $_POST['price'];
    $sql = "INSERT INTO homestay (houseID, houseName, price) VALUES ('$houseID', '$houseName', '$price')";
    $result = mysqli_query($connection, $sql);

    if ($result)
        echo "<script>alert('Homestay added successfully!')</script>";
    else
        echo "<script>alert('Homestay failed to be added')</script>";
    echo "<script>window.location='admin_homestay_list.php'</script>";
}

?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/form.css">
    <title>Add New Homestay</title>
</head>

<body>
    <h3 class="homestay">ADD NEW HOMESTAY</h3>
    <form action="admin_homestay_insert.php" method="post" class="homestay">
        <table>
            <tr>
                <td style="text-align: left;">House ID: </td>
                <td><input type="text" name="houseID" placeholder="Enter house no."></td>
            </tr>
            <tr>
                <td style="text-align: left;">Homestay Name: </td>
                <td><input type="text" name="houseName" placeholder="Enter house name"></td>
            </tr>
            <tr>
                <td style="text-align: left;">Price/Night: </td>
                <td><input type="text" name="price" placeholder="Enter price"></td>
            </tr>
            <tr>
                <td colspan="2"><button style="padding: 7px 8px 7px 40px;" class="add" type="submit">Add</button></td>
            </tr>
        </table>
    </form>
</body>

</html>