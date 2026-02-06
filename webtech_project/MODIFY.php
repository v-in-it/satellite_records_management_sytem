<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "SATELLITE");

if (isset($_POST['update'])) {
    $id = $_POST['id'];           // Satellite ID
    $change = $_POST['change'];   // Field to update (satellite_name, launch_date, etc.)
    $new_value = $_POST['new_value']; // New value to set

    // Query based on the selected option
    switch ($change) {
        case 1:
            $q = "UPDATE add_satellite SET satellite_name = '$new_value' WHERE id = '$id'";
            break;
        case 2:
            $q = "UPDATE add_satellite SET launch_date = '$new_value' WHERE id = '$id'";
            break;
        case 3:
            $q = "UPDATE add_satellite SET satellite_type = '$new_value' WHERE id = '$id'";
            break;
        case 4:
            $q = "UPDATE add_satellite SET launch_vehicle = '$new_value' WHERE id = '$id'";
            break;
        case 5:
            $q = "UPDATE add_satellite SET ground_stations = '$new_value' WHERE id = '$id'";
            break;
        case 6:
            $q = "UPDATE add_satellite SET description = '$new_value' WHERE id = '$id'";
            break;
        default:
            echo "<script>alert('Invalid option selected.');</script>";
            break;
    }

    // Execute the update query
    if (isset($q)) {
        $r = mysqli_query($conn, $q);
        if ($r) {
            echo "<script>alert('Satellite updated successfully.');</script>";
        } else {
            echo "<script>alert('Error updating satellite.');</script>";
        }
    }
}

// Fetch satellite records
$q1 = "SELECT * FROM add_satellite";
$r1 = mysqli_query($conn, $q1);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Satellite Details</title>
    <style>
        /* Your existing CSS styles */
        body {
            background-image: url('satellite_bg.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100% 100%;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        #update {
            border: 2px solid black;
            background-color: lightgray;
            padding: 50px;
            border-radius: 20px;
            margin: 125px auto;
            width: 70%;
            text-align: center;
        }

        header, footer {
            width: 100%;
            position: fixed;
            left: 0;
            padding: 10px 0;
            text-align: center;
            color: white;
            z-index: 999;
        }

        header {
            top: 0;
            background: linear-gradient(to right, #FF5722, #FFEB3B);
            border-bottom: 2px solid black;
        }

        footer {
            bottom: 0;
            background-color: blue;
        }

        table {
            width: 100%;
            margin: 30px auto;
            border-collapse: collapse;
            font-size: 18px;
        }

        table, th, td {
            border: 2px solid black;
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: #FFEB3B;
            color: black;
        }

        td img {
            max-width: 100px;
            height: auto;
        }

        #btn:hover {
            background-color: darkblue; 
        }

        #btn {
            width: 100px;
            background-color: rgba(0, 0, 255, 0.907);
            color: white;
            border-radius: 50px;
            font-size: larger;
        }

        a {
            color: black;
            text-decoration: none;
        }

        a:hover {
            color: red;
        }

        label {
            font-size: large;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        select, input[type="text"] {
            font-size: 16px; 
            width: 90%;      
            margin: 10px 0;  
            border: 2px solid black; 
            border-radius: 10px; 
            text-align: center; 
            height:30px
        }

        #btn {
            background-color: red;
            font-color: white;
        }

        body > *:not(header):not(footer) {
            padding-top: 80px;
            padding-bottom: 80px;
        }
    </style>
</head>
<body>
    <header>
        <table border="0" width="100%" height="60px" class="header-bg" style="margin: 0; padding: 0;">
            <tr style="border: 2px solid black; font-size: large; color: black;">
                <th><a href="about_us.html">About Us</a></th>
                <th><a href="satellite_homepage.html">Home</a></th>
                <th style="padding: 10px; text-align: center; font-size: 24px;">Satellite Management</th>
                <th><a href="account.html">My Account</a></th>
                <th><a href="login.html">Log Out</a></th>
            </tr>
        </table>
    </header>

    <div id="update">
        <h2>Update Satellite Details</h2><br>
        
        <table>
            <thead>
                <tr>
                    <th>Satellite Name</th>
                    <th>Launch Date</th>
                    <th>Satellite Type</th>
                    <th>Launch Vehicle</th>
                    <th>Ground Stations</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if (mysqli_num_rows($r1) > 0) {
                    while ($row = mysqli_fetch_assoc($r1)) {
                        echo "<tr>
                            <td>" . $row['satellite_name'] . "</td>
                            <td>" . $row['launch_date'] . "</td>
                            <td>" . $row['satellite_type'] . "</td>
                            <td>" . $row['launch_vehicle'] . "</td>
                            <td>" . $row['ground_stations'] . "</td>
                            <td>" . $row['description'] . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No satellites found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <form method="POST" action="">
            <label id="id">Select Satellite to Update:</label>
            <select name="id" required>
                <option value="">Select a satellite</option>
                <?php
                // Re-fetch records to populate the dropdown list
                $r1 = mysqli_query($conn, $q1);
                while ($row = mysqli_fetch_assoc($r1)) {
                    echo "<option value='" . $row['id'] . "'>" . $row['satellite_name'] . "</option>";
                }
                ?>
            </select><br>

            <label id="change">What do you want to update?</label>
            <select name="change" required>
                <option value="1">Satellite Name</option>
                <option value="2">Launch Date</option>
                <option value="3">Satellite Type</option>
                <option value="4">Launch Vehicle</option>
                <option value="5">Ground Stations</option>
                <option value="6">Description</option>
            </select><br>

            <label id="new_value">New Value:</label><br>
            <input type="text" name="new_value" placeholder="Enter new value" required><br>

            <button type="submit" name="update" id="btn">Update</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2024 Satellite Management. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php
// Close the connection
mysqli_close($conn);
?>
