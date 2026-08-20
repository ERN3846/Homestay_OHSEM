<?php
  session_start();
  if(isset($_SESSION['login']))
  {
    header('LOCATION: clientmenu.php');
    die();
  }
  if(isset($_SESSION['admin']))
  {
    header('LOCATION: adminmenu.php');
    die();
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>
    <div class="main">
        <h3 class="Title">OHSEM HOMESTAY</h3>
        <div class="inside">
            <h3 class="login">SIGN IN</h3>
            <form action="login.php" method="post" class="login">
                <table>
                    <tr>
                        <td><img src="../img/user.png" alt="User Icon" style="width: 30px;"></td>
                        <td><input type="text" name="username_form" placeholder="Username" required></td>
                    </tr>
                    <tr>
                        <td><img src="../img/lock.png" alt="Lock Icon" style="width: 30px;"></td>
                        <td><input type="password" name="password_form" placeholder="Password" required></td>
                    </tr>
                </table>

                <button class="login" type="submit">Login</button>
                <button class="signup" type="button" onclick="window.location='../signup.html'">Sign Up</button>
            </form>
        </div>
    </div>
</body>

</html>