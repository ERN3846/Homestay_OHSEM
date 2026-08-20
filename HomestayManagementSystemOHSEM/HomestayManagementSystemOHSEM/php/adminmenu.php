<?php
  session_start();
  if(!isset($_SESSION['admin']))
  {
    header('LOCATION: adminlogin.php');
    die();
  }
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
        <iframe class="header" src="../adminheader.html" name="header"></iframe>
        <iframe class="menu" src="../adminmenulist.html" name="menu"></iframe>
        <iframe class="content" src="admin_homestay_list.php" name="content"></iframe>
    </div>
</body>

</html>