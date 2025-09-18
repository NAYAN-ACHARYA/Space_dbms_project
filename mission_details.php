<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mission Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .mission-details {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
            max-width: 800px;
            margin: 20px auto;
            background-color: #f9f9f9;
            text-align: center;
            margin-bottom:100px;
        }
        .mission-details h2 {
            text-align: center;
            color: #333;
        }
        .mission-details p {
            font-size: 16px;
            color: #555;
            margin: 8px 0;
        }
        .mission-details .label {
            font-weight: bold;
            color: #000;
        }
        .mission-image {
            max-width: 50%;
            height:auto;
            border-radius: 8px;
            margin-top: 15px;
            margin-bottom: 55px;
        }
    </style>
</head>
<body>
<header>
    <h1>Space Research Organization</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="mission.php">Mission</a></li>
            <li><a href="satellites.php">Satellites</a></li>
            <li><a href="astronauts.php">Astronauts</a></li>
            <li><a href="space_centers.php">Space Centers</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<?php
include 'db_connect.php'; // Include your database connection file

if (isset($_GET['id'])) {
    $mission_id = intval($_GET['id']);
    
    // Fetch mission details along with space center and aggregated astronaut details
    $sql = "
        SELECT 
            missions.name AS mission_name, 
            missions.description, 
            missions.launch_date, 
            missions.status,
            missions.img_url,
            space_centers.name AS space_center_name, 
            space_centers.location AS space_center_location,
            GROUP_CONCAT(CONCAT(astronauts.name, ' (', astronauts.nationality, ')') SEPARATOR ', ') AS astronauts
        FROM missions
        LEFT JOIN space_centers ON missions.space_center_id = space_centers.id
        LEFT JOIN astronauts ON astronauts.mission_id = missions.id
        WHERE missions.id = $mission_id
        GROUP BY missions.id
    ";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "<div class='mission-details'>";
        echo "<h2>Mission Details</h2>";

        while ($row = $result->fetch_assoc()) {
            echo "<p><span class='label'>Mission Name:</span> {$row['mission_name']}</p>";
            echo "<p><span class='label'>Description:</span> {$row['description']}</p>";
            if(!empty($row['launch_date'])){echo "<p><span class='label'>Launch Date:</span> {$row['launch_date']}</p>";}
            else {echo '<p><span class="label">Launch Date: </span>Yet to be decided</p>';}
            echo "<p><span class='label'>Status:</span> {$row['status']}</p>";
            echo "<p><span class='label'>Space Center:</span> {$row['space_center_name']} ({$row['space_center_location']})</p>";
            echo "<p><span class='label'>Astronauts:</span> {$row['astronauts']}</p>"; 
            if (!empty($row['img_url'])) {
                echo "<img src='{$row['img_url']}' alt='Mission Image' class='mission-image'>";
            } else {
                echo "<p>No image available for this mission.</p>";
            }
        }
        echo "</div>";
    } else {
        echo "<p>No details found for this mission.</p>";
    }
} else {
    echo "<p>Invalid mission ID.</p>";
}
?>


<footer>
    <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>
</body>
</html>
