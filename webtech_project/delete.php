<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

// Check for successful connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete Record Function
if (isset($_GET['delete_id']) && isset($_GET['table'])) {
    $id = $_GET['delete_id'];
    $table = $_GET['table'];

    // Determine which table to delete from
    if ($table == 'login') {
        // Delete from login table using 'Uname' column
        $query = "DELETE FROM login WHERE Uname = ?";
    } elseif ($table == 'signup') {
        // Delete from signup table using 'Uname' column
        $query = "DELETE FROM signup WHERE Uname = ?";
    } elseif ($table == 'add_satellite') {
        // Delete from add_satellite table using 'satellite_name' column
        $query = "DELETE FROM add_satellite WHERE satellite_name = ?";
    } else {
        die("Invalid table name.");
    }

    // Prepare the query
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id);

    // Execute and show result
    if ($stmt->execute()) {
        echo "<script>alert('Record deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting record');</script>";
    }
    $stmt->close();
}

// Fetch records from the `add_satellite` table
$satellite_records = mysqli_query($conn, "SELECT * FROM add_satellite");

// Fetch records from the `signup` table
$signup_records = mysqli_query($conn, "SELECT * FROM signup");

// Fetch records from the `login` table
$login_records = mysqli_query($conn, "SELECT * FROM login");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Records from Tables</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        #container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #f8f8f8;
            font-weight: bold;
        }

        a {
            color: #d9534f;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        #btn:hover {
            background-color: #c9302c;
        }

        #btn {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<div id="container">
    <h2>Delete Records from Tables</h2>

    <!-- Login Table -->
    <h3>Delete Records from Login Table</h3>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($login_records)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['Uname']) ?></td>
                    <td><?= htmlspecialchars($row['Password']) ?></td>
                    <td>
                        <a href="?delete_id=<?= urlencode($row['Uname']) ?>&table=login" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Signup Table -->
    <h3>Delete Records from Signup Table</h3>
    <table>
        <thead>
            <tr>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Date of Birth</th>
                <th>Contact Number</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($signup_records)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['Role']) ?></td>
                    <td><?= htmlspecialchars($row['Fname']) ?></td>
                    <td><?= htmlspecialchars($row['Lname']) ?></td>
                    <td><?= htmlspecialchars($row['Uname']) ?></td>
                    <td><?= htmlspecialchars($row['Eid']) ?></td>
                    <td><?= htmlspecialchars($row['Password']) ?></td>
                    <td><?= htmlspecialchars($row['Dob']) ?></td>
                    <td><?= htmlspecialchars($row['Cno']) ?></td>
                    <td><?= htmlspecialchars($row['Gender']) ?></td>
                    <td>
                        <a href="?delete_id=<?= urlencode($row['Uname']) ?>&table=signup" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Add Satellite Table -->
    <h3>Delete Records from Add Satellite Table</h3>
    <table>
        <thead>
            <tr>
                <th>Satellite Name</th>
                <th>Launch Date</th>
                <th>Satellite Type</th>
                <th>Launch Vehicle</th>
                <th>Ground Station</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($satellite_records)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['satellite_name']) ?></td>
                    <td><?= htmlspecialchars($row['launch_date']) ?></td>
                    <td><?= htmlspecialchars($row['satellite_type']) ?></td>
                    <td><?= htmlspecialchars($row['launch_vehicle']) ?></td>
                    <td><?= htmlspecialchars($row['ground_stations']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <a href="?delete_id=<?= urlencode($row['satellite_name']) ?>&table=add_satellite" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>
