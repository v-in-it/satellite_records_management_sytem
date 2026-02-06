<?php
// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $satellite_name = isset($_POST['satellite_name']) ? $_POST['satellite_name'] : '';
    $launch_date = isset($_POST['launch_date']) ? $_POST['launch_date'] : '';
    $satellite_type = isset($_POST['satellite_type']) ? $_POST['satellite_type'] : '';
    $launch_vehicle = isset($_POST['launch_vehicle']) ? $_POST['launch_vehicle'] : '';
    $ground_stations = isset($_POST['ground_stations']) ? implode(", ", $_POST['ground_stations']) : ''; // Convert array to string
    $description = isset($_POST['description']) ? $_POST['description'] : '';

    // Check if required fields are empty
    if (empty($satellite_name) || empty($launch_date) || empty($satellite_type) || empty($launch_vehicle) || empty($description)) {
        echo "Please fill in all required fields.";
    } else {
        // Prepare an SQL statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO add_satellite (satellite_name, launch_date, satellite_type, launch_vehicle, ground_stations, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $satellite_name, $launch_date, $satellite_type, $launch_vehicle, $ground_stations, $description);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to isro.html after successful addition
            header("Location: isro.html");
            exit(); // Ensure that no further code is executed after the redirect
        } else {
            echo "Error adding satellite: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    }
}

// Close the database connection
mysqli_close($conn);
