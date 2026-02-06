<?php

// Database connection parameters
$host = 'localhost'; // or '127.0.0.1'
$user = 'root'; // adjust if you have a different username
$pass = ''; // adjust if you have a password
$db = 'SATELLITE';

// Create a connection to MySQL
$conn = mysqli_connect($host, $user, $pass);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "<br>");
}

// Select the SATELLITE database
if (mysqli_select_db($conn, $db)) {
    echo "Database 'SATELLITE' selected successfully<br>";
} else {
    die("Database selection failed: " . mysqli_error($conn) . "<br>");
}

// Create the SIGNUP table
$x1 = "CREATE TABLE IF NOT EXISTS SIGNUP (
    Role VARCHAR(12),
    Fname VARCHAR(20),
    Lname VARCHAR(20),
    Uname VARCHAR(20),
    Eid VARCHAR(20),
    Password VARCHAR(20),
    Dob DATE,
    Cno VARCHAR(12),
    Gender VARCHAR(11)
)";
$y1 = mysqli_query($conn, $x1);

if ($y1) {
    echo "SIGNUP table created successfully<br>";
} else {
    echo "SIGNUP table creation failed: " . mysqli_error($conn) . "<br>";
}

// Close the connection
mysqli_close($conn);

?>
