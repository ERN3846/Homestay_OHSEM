<?php
session_start();
if (!isset($_SESSION['login'])) {
  header('LOCATION: clientlogin.php');
  die();
}

$username = $_SESSION['login'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <link rel="stylesheet" href="../css/main.css">
</head>

<body>
  <div>
    <iframe class="header" src="../clientheader.html" name="header"></iframe>
    <iframe class="menu" src="clientmenulist.php" name="menu"></iframe>
    <iframe class="content" src="../home.html" name="content"></iframe>
  </div>
</body>

</html>