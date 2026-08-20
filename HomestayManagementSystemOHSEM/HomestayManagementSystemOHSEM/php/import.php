<?php
include('conn.php'); // Include the database connection

$timetableName = $_POST['tablename']; // Get the table name from the form
$filename = $_FILES['filename']['tmp_name']; // Get the uploaded file path

$file = fopen($filename, "r"); // Open the file for reading
$success = true; // Initialize success flag

while (($field = fgetcsv($file)) !== false) { // Loop through the file until end of file
    if ($timetableName === "homestay") {
        $houseID = $field[0];
        $houseName = $field[1];
        $price = $field[2];
        $sql = "INSERT INTO homestay (houseID, houseName, price) VALUES ('$houseID', '$houseName', '$price')";
        if (!mysqli_query($connection, $sql)) {
            $success = false;
        }
    }

    if ($timetableName === "client") {
        $name = $field[0];
        $ic = $field[1];
        $username = $field[2];
        $email = $field[3];
        $phone = $field[4];
        $password = $field[5];
        $sql = "INSERT INTO client (name, ic, username, email, phone, password) VALUES ('$name', '$ic', '$username', '$email', '$phone', '$password')";
        if (!mysqli_query($connection, $sql)) {
            $success = false;
        }
    }
}

fclose($file); // Close the file

if ($success) {
    echo "<script>alert('Record successfully imported');</script>";
} else {
    echo "<script>alert('Record not successfully imported');</script>";
}
echo "<script>window.location='homestay_list.php'</script>";

mysqli_close($conn);
