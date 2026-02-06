<?php
// Retrieve form data from the POST request
$f = $_POST["fname"];
$l = $_POST["lname"];
$d = $_POST["dob"];
$e = $_POST["email"];
$p = $_POST["pass"];
$g = $_POST["gender"];
$s = $_POST["state"];
$ln = isset($_POST["language"]) ? $_POST["language"] : [];

// Convert selected languages into a single string
$lang = "";
foreach ($ln as $i) {
    $lang .= "$i ";
}

// Establish a connection to the SATELLITE database
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

if ($conn) {
    echo "Connected successfully<br>";
} else {
    echo "Connection failed<br>";
    exit();
}

// Insert data into the SIGNUP table in the SATELLITE database
$q1 = "INSERT INTO SIGNUP (FNAME, LNAME, DOB, EMAIL, PASSWORD, GENDER, COUNTRY, LANGUAGE) 
       VALUES ('$f', '$l', '$d', '$e', '$p', '$g', '$s', '$lang')";
$r1 = mysqli_query($conn, $q1);

if ($r1) {
    echo "Inserted successfully<br>";
} else {
    echo "Insert failed: " . mysqli_error($conn) . "<br>";
}
// Redirect to the home page
header("Location: home.html");
exit(); // Ensure no further code is executed after redirection


