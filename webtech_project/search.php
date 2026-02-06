<?php
// Database connection
$host = 'localhost';
$db = 'satellite';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Check if a search query is set
$query = isset($_GET['query']) ? $_GET['query'] : '';
$sql = "SELECT * FROM add_satellite";
if ($query) {
    $sql .= " WHERE satellite_name LIKE :query";
}
$stmt = $pdo->prepare($sql);

// Bind the query parameter if it exists
if ($query) {
    $stmt->execute(['query' => '%' . $query . '%']);
} else {
    $stmt->execute();
}

$satellites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satellite Checkout</title>
    <style>
        /* Add your CSS styling here */
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        header {
            background: linear-gradient(to right, #FF5722, #FFEB3B);
            padding: 10px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        header table {
            width: 100%;
            border-collapse: collapse;
        }
        header th {
            font-size: large;
            color: black;
            padding: 10px;
        }
        .header a {
            color: black;
            text-decoration: none;
            margin: 0 15px;
        }
        .cart-page {
            display: flex;
            margin: 20px;
        }
        .sidebar {
            width: 25%;
            background-color: greenyellow;
            padding: 20px;
            border-radius: 8px;
            margin-right: 20px;
        }
        .satellite-table {
            width: 73%;
            border-collapse: collapse;
            margin-left: auto;
            margin-right: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .satellite-table tr {
            border-bottom: 1px solid #ddd;
        }
        .satellite-table td {
            padding: 15px;
        }
        .satellite-details {
            display: flex;
            align-items: center;
        }
        .satellite-details img {
            width: 80px;
            height: auto;
            margin-right: 10px;
        }
        .satellite-info p {
            margin: 5px 0;
        }
        .quantity-input {
            border-radius: 20px;
            width: 60px;
            padding: 5px;
            border: 1px solid #ccc;
        }
        .btn {
            border-radius: 20px;
            background-color: #FF5722;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #e64a19;
        }
        footer {
            background-color: blue;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            bottom: 0;
            width: 100%;
            margin-top: 20px;
        }
    </style>
    <script>
        // JavaScript function to handle AJAX-based search
        function searchSatellite(event) {
            event.preventDefault(); // Prevent the default form submission
            
            const query = document.getElementById('searchInput').value;

            // Perform AJAX request to fetch data based on search query
            fetch(`search.php?query=${query}`)
                .then(response => response.text())
                .then(data => {
                    document.querySelector('.satellite-table').innerHTML = data;
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</head>
<body>

<header>
    <table>
        <tr>
            <th>Satellite Management</th>
            <th>
                <!-- Search form -->
                <form onsubmit="searchSatellite(event)">
                    <input type="search" id="searchInput" placeholder="Search Satellites" autofocus>
                    <button type="submit" class="btn">Search</button>
                </form>
            </th>
            <th><a href="isro.html">Home</a></th>
            <th><a href="s1.html">My Account</a></th>
            <th><a href="login.html">Log Out</a></th>
        </tr>
    </table>
</header>

<div class="cart-page">
    <div class="sidebar">
        <!-- Sidebar content (e.g., Total Satellites, Discount, etc.) -->
    </div>
    
    <table class="satellite-table">
        <?php foreach ($satellites as $satellite): ?>
        <tr>
            <td>
                <div class="satellite-details">
                    <div class="satellite-info">
                        <p><strong>Satellite Name:</strong> <?= htmlspecialchars($satellite['satellite_name']); ?></p>
                        <p><strong>Launch Date:</strong> <?= htmlspecialchars($satellite['launch_date']); ?></p>
                        <p><strong>Type:</strong> <?= htmlspecialchars($satellite['satellite_type']); ?></p>
                        <p><strong>Launch Vehicle:</strong> <?= htmlspecialchars($satellite['launch_vehicle']); ?></p>
                        <p><strong>Ground Stations:</strong> <?= htmlspecialchars($satellite['ground_stations']); ?></p>
                        <p><strong>Description:</strong> <?= htmlspecialchars($satellite['description']); ?></p>
                    </div>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<footer>
    <p>&copy; 2024 Satellite Management. All Rights Reserved.</p>
</footer>

</body>
</html>
