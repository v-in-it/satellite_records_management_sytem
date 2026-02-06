<?php

// Select the SATELLITE database
if (mysqli_select_db($conn, "SATELLITE")) {
    echo "Database 'SATELLITE' selected successfully<br>";
} else {
    die("Database selection failed: " . mysqli_error($conn) . "<br>");
}

// Create the LOGIN table
$createLoginTable = "CREATE TABLE IF NOT EXISTS LOGIN (
    Uname VARCHAR(20) NOT NULL,
    Password VARCHAR(50) NOT NULL
)";
$loginTableResult = mysqli_query($conn, $createLoginTable);
if ($loginTableResult) {
    echo "LOGIN table created successfully<br>";
} else {
    echo "LOGIN table creation failed: " . mysqli_error($conn) . "<br>";
}

// Create the ADD_SATELLITE table
$createSatelliteTable = "CREATE TABLE IF NOT EXISTS ADD_SATELLITE (
    id INT AUTO_INCREMENT PRIMARY KEY,
    satellite_name VARCHAR(50) NOT NULL,
    launch_date DATE NOT NULL,
    satellite_type VARCHAR(30) NOT NULL,
    launch_vehicle VARCHAR(30) NOT NULL,
    ground_stations VARCHAR(50) NOT NULL,
    description TEXT
)";
$satelliteTableResult = mysqli_query($conn, $createSatelliteTable);
if ($satelliteTableResult) {
    echo "ADD_SATELLITE table created successfully<br>";
} else {
    echo "ADD_SATELLITE table creation failed: " . mysqli_error($conn) . "<br>";
}

// Close the connection
mysqli_close($conn);
?>
