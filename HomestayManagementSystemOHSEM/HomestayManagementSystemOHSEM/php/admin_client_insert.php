<?php
include('conn.php');
if (isset($_POST['ic'])) {
    $ic = $_POST['ic'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO client (name, ic, username, email, phone, password) VALUES ('$name', '$ic', '$username', '$email', '$phone', '$password')";
    $result = mysqli_query($connection, $sql);

    if ($result)
        echo "<script>alert('Client added successfully')</script>";
    else
        echo "<script>alert('Fail to add client')</script>";
    echo "<script>window.location='admin_client_list.php'</script>";
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../css/form.css">

    <style>
        td {
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="container">
        <h3 class="client">ADD NEW CLIENT</h3>
        <form action="admin_client_insert.php" method="post" class="client">
            <table>
                <tr>
                    <td class="color">Name: </td>
                    <td>
                        <input type="text" name="name" placeholder="Enter client's name" required>
                    </td>
                </tr>
                <tr>
                    <td class="color">IC Number: </td>
                    <td>
                        <input type="text" name="ic" placeholder="Enter client's IC number" required>
                    </td>
                </tr>
                <tr>
                    <td class="color">Username: </td>
                    <td>
                        <input type="text" name="username" placeholder="Enter client's username" required>
                    </td>
                </tr>
                <tr>
                    <td class="color">Email: </td>
                    <td>
                        <input type="text" name="email" placeholder="Enter client's email" required>
                    </td>
                </tr>
                <tr>
                    <td class="color">Phone Number: </td>
                    <td>
                        <input type="text" name="phone" placeholder="Enter client's phone number" required>
                    </td>
                </tr>
                <tr>
                    <td class="color">Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="Enter client's password" required>
                    </td>
                </tr>
            </table>
            <button style="padding: 7px 8px 7px 40px;" class="save" type="submit">Save</button>
        </form>
        <div class="button-container">
            <button class="blue" onclick="change_colour(0)">Blue</button>
            <button class="green" onclick="change_colour(1)">Green</button>
            <button class="red" onclick="change_colour(2)">Red</button>
            <button class="black" onclick="change_colour(3)">Black</button>
        </div>

        <script>
            function check() {
                var id = document.getElementById("id").value;
                if (id === "")
                    alert("Please insert IC no.");
                else if (id.length > 4)
                    alert("Please insert ID not more than 4 characters");
            }

            function change_colour(n) {
                var colors = ["Blue", "Green", "Red", "Black"];
                var text = document.getElementsByClassName("color");
                for (var i = 0; i < text.length; i++) {
                    text[i].style.color = colors[n];
                }
            }
        </script>
</body>

</html>