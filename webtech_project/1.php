<?php

$conn = mysqli_connect("localhost","root","");

if ($conn) {
	echo"<br>connected successfully";
}
else{
    	echo"<br>connection failed";
	exit();
}

$q1 = "CREATE DATABASE SATELLITE";
$r1 = mysqli_query($conn,$q1);
if ($r1) {
    echo "<br>Database created successfully<br>";
} else {
    echo "Database creation failed<br>";
}

mysqli_select_db($conn,"SATELLITE");
$q2 = "CREATE TABLE SIGNUP (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    role ENUM('Scientist', 'Engineer') NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    username VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dob DATE NOT NULL,
    datetime DATETIME NOT NULL,
    confirm_time TIME NOT NULL,
    favorite_color VARCHAR(7) NOT NULL,
    contact_number VARCHAR(10) NOT NULL,
    search VARCHAR(100),
    website VARCHAR(100),
    gender ENUM('male', 'female', 'other') NOT NULL,
    terms TINYINT(1) NOT NULL DEFAULT 0,
    experience INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully.<br>";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
