<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Space Centers</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .space-center-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            margin: 20px 0;
            padding: 20px;
            text-align: center;
        }
        .space-center-card h5 {
            margin-bottom: 10px;
            color: #333;
        }
        .space-center-card p {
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
    <h2 class="text-center">Space Centers</h2>
    <div class="row">
        <?php
        include 'space_center_check.php';
        $space_centers = getAllSpaceCenters();
        if ($space_centers->num_rows > 0) {
            while ($row = $space_centers->fetch_assoc()) {
                echo "<div class='col-md-4'>";
                echo "<div class='space-center-card'>";
                echo "<h5>{$row['name']}</h5>";
                echo "<p><strong>Location:</strong> {$row['location']}</p>";
                echo "<p><strong>Established:</strong> {$row['established']}</p>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-center'>No space centers found.</p>";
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
