<?php
// Establish a connection to the database
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}
echo "Connection successful<br>";

// Display data from SIGNUP table
echo "<h3>SIGNUP Table</h3>";
$q1 = "SELECT * FROM SIGNUP";
$r1 = mysqli_query($conn, $q1);

if ($r1) {
    $n1 = mysqli_num_rows($r1);
    echo "Number of records in SIGNUP = " . $n1 . "<br>";

    echo "<table border='1'>
            <tr>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Email ID</th>
                <th>Password</th>
                <th>Date of Birth</th>
                <th>Contact Number</th>
                <th>Gender</th>
            </tr>";

    while ($info = mysqli_fetch_assoc($r1)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($info['Role']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Fname']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Lname']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Uname']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Eid']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Password']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Dob']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Cno']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Gender']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Error displaying SIGNUP data: " . mysqli_error($conn) . "<br>";
}

// Display data from LOGIN table
echo "<h3>LOGIN Table</h3>";
$q2 = "SELECT * FROM LOGIN";
$r2 = mysqli_query($conn, $q2);

if ($r2) {
    $n2 = mysqli_num_rows($r2);
    echo "Number of records in LOGIN = " . $n2 . "<br>";

    echo "<table border='1'>
            <tr>
                <th>Username</th>
                <th>Password</th>
            </tr>";

    while ($info = mysqli_fetch_assoc($r2)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($info['Uname']) . "</td>";
        echo "<td>" . htmlspecialchars($info['Password']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Error displaying LOGIN data: " . mysqli_error($conn) . "<br>";
}

// Display data from add_satellite table
echo "<h3>add_satellite Table</h3>";
$q3 = "SELECT * FROM add_satellite";
$r3 = mysqli_query($conn, $q3);

if ($r3) {
    $n3 = mysqli_num_rows($r3);
    echo "Number of records in add_satellite = " . $n3 . "<br>";

    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Satellite Name</th>
                <th>Launch Date</th>
                <th>Satellite Type</th>
                <th>Launch Vehicle</th>
                <th>Ground Stations</th>
                <th>Description</th>
            </tr>";

    while ($info = mysqli_fetch_assoc($r3)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($info['id']) . "</td>";
        echo "<td>" . htmlspecialchars($info['satellite_name']) . "</td>";
        echo "<td>" . htmlspecialchars($info['launch_date']) . "</td>";
        echo "<td>" . htmlspecialchars($info['satellite_type']) . "</td>";
        echo "<td>" . htmlspecialchars($info['launch_vehicle']) . "</td>";
        echo "<td>" . htmlspecialchars($info['ground_stations']) . "</td>";
        echo "<td>" . htmlspecialchars($info['description']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Error displaying add_satellite data: " . mysqli_error($conn) . "<br>";
}

// Close the connection
mysqli_close($conn);
?>
