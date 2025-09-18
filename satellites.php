<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Satellites</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .satellite-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            margin: 20px 0;
            padding: 20px;
            text-align: center;
        }
        .satellite-card h5 {
            margin-bottom: 10px;
            color: #333;
        }
        .satellite-card p {
            font-size: 14px;
            color: #555;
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
<div class="container">
    <h2 class="text-center">Satellites</h2>
    <div class="row">
        <?php
        include 'satellites_check.php';
        $satellites = getAllSatellites();
        if ($satellites->num_rows > 0) {
            while ($row = $satellites->fetch_assoc()) {
                echo "<div class='col-md-4'>";
                echo "<div class='satellite-card'>";
                echo "<h5>{$row['name']}</h5>";
                if (!empty($row['launch_date'])) {
                    echo "<p><strong>Launch Date:</strong> {$row['launch_date']}</p>";
                } else {
                    echo "<p><strong>Launch Date:</strong> Yet to be decided</p>";
                }
                echo "<p><strong>Status:</strong> {$row['status']}</p>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-center'>No satellites found.</p>";
        }
        ?>
    </div>
</div>
<br><br><br><br>
<footer>
    <p class="text-center">&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>
</body>
</html>
