<?php
include('conn.php');

if (isset($_POST['ic'])) {
    $ic = $_POST['ic'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "UPDATE client SET name = '$name', phone = '$phone', username = '$username', email = '$email', password = '$password' WHERE ic = '$ic'";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "<script>alert('Profile updated!');</script>";
    } else {
        echo "<script>alert('Fail to update profile.');</script>";
    }
    echo "<script>window.location='../home.html'</script>";
}

if (isset($_GET['ic'])) {
    $ic = $_GET['ic'];
    $sql = "SELECT * FROM client WHERE ic = '$ic'";
    $result = mysqli_query($connection, $sql);
    while ($client = mysqli_fetch_array($result)) {
        $name = $client["name"];
        $phone = $client["phone"];
        $username = $client['username'];
        $email = $client['email'];
        $password = $client["password"];
    }
} else {
    echo "<script>alert('Invalid client ID'); window.location='admin_client_list.php';</script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/form.css">
    <title>Update Profile</title>
</head> 

<body>
    <h3 class="client">UPDATE PROFILE</h3>
    <form action="client_profile.php" method="POST" class="client">
        <table>
            <tr>
                <td style="text-align: left;">Name: </td>
                <td>
                    <input type="text" name="name" value="<?php echo $name; ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">IC Number: </td>
                <td>
                    <input class="readonly" readonly type="text" name="ic" value="<?php echo $ic; ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Username: </td>
                <td>
                    <input type="text" name="username" value="<?php echo $username; ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Email: </td>
                <td>
                    <input type="text" name="email" value="<?php echo $email; ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Phone Number: </td>
                <td>
                    <input type="text" name="phone" value="<?php echo $phone; ?>">
                </td>
            </tr>
            <tr>
                <td style="text-align: left;">Password: </td>
                <td>
                    <input type="text" name="password" value="<?php echo $password; ?>">
                </td>
            </tr>
        </table>
        <button style="padding: 7px 8px 7px 40px;" class="update" type="submit">Update</button>
    </form>
</body>

</html>