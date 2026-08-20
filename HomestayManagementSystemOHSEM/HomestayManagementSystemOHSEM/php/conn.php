<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'homestaydb';

// Establish a connection to the database
$connection = mysqli_connect($host, $user, $password, $database);

// Check the connection
if (!$connection) {
    die('Connection to MySQL failed: ' . mysqli_connect_error());
}

// Set the charset to utf8mb4 for full Unicode support
if (!mysqli_set_charset($connection, 'utf8mb4')) {
    die('Error setting charset: ' . mysqli_error($connection));
}

?>