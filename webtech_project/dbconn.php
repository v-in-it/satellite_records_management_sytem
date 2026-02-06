<?php
// Establish database connection
$conn = mysqli_connect("localhost", "root", ""); // Add password if required

if ($conn) {
    echo "Connected successfully<br>";
} else {
    die("Connection failed: " . mysqli_connect_error() . "<br>");
}

// Drop the "SATELLITE" database if it exists
$q0 = "DROP DATABASE IF EXISTS SATELLITE";
if (mysqli_query($conn, $q0)) {
    echo "Existing Satellite database dropped successfully<br>";
} else {
    die("Failed to drop database: " . mysqli_error($conn) . "<br>");
}

// Create the "SATELLITE" database
$q1 = "CREATE DATABASE SATELLITE";
$r1 = mysqli_query($conn, $q1);
if ($r1) {
    echo "Satellite database created successfully<br>";
} else {
    die("Database creation failed: " . mysqli_error($conn) . "<br>");
}
// Close the connection
mysqli_close($conn);
?>