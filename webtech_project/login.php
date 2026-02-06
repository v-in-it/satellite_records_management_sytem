<?php
// Start the session to keep track of logged-in users
session_start();

// Get the username and password from the form submission
$username = $_POST["username"];
$password = $_POST["password"];

// Connect to the SATELLITE database
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare and execute a SQL statement to find the user
$stmt = $conn->prepare("SELECT Password FROM SIGNUP WHERE Uname = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

// Check if the username exists in the database
if ($stmt->num_rows > 0) {
    // Bind the result to a variable
    $stmt->bind_result($hashed_password);
    $stmt->fetch();

    // Verify the password entered by the user
    if ($password === $hashed_password) {
        // Password is correct, log the user in
        $_SESSION['username'] = $username; // Store username in session
        
        // Insert login data into the LOGIN table
        $login_stmt = $conn->prepare("INSERT INTO LOGIN (Uname, Password) VALUES (?, ?)");
        $login_stmt->bind_param("ss", $username, $password);
        $login_stmt->execute();
        $login_stmt->close();
        
        header("Location: isro.html"); // Redirect to homepage
        exit();
    } else {
        // Password is incorrect
        echo "Invalid username or password.";
    }
} else {
    // Username does not exist
    echo "Invalid username or password.";
}

// Close the prepared statement and database connection
$stmt->close();
mysqli_close($conn);
?>
