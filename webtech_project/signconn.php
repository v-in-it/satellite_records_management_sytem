<?php
// Retrieve form data from the POST request
$role = $_POST["role"];
$fname = $_POST["fname"];
$lname = $_POST["lname"];
$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["pass"];
$dob = $_POST["dob"];
$contact_number = $_POST["contact_number"];
$gender = $_POST["gender"];

// Establish a connection to the SATELLITE database
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare an SQL statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO SIGNUP (Role, Fname, Lname, Uname, Eid, Password, Dob, Cno, Gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssis", $role, $fname, $lname, $username, $email, $password, $dob, $contact_number, $gender);

if ($stmt->execute()) {
    echo "Inserted successfully<br>";
} else {
    echo "Insert failed: " . $stmt->error . "<br>";
}

// Redirect to the login page
header("Location: login.html");
exit();
?>
