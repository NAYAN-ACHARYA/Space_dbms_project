<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Missions</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .mission-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            margin: 20px 0;
            padding: 20px;
            text-align: center;
        }
        .mission-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-top: 15px;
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
    <h2>Missions</h2>
    <div class="row">
        <?php
        include 'mission_check.php';
        $missions = getAllMissions();
        if ($missions->num_rows > 0) {
            while ($row = $missions->fetch_assoc()) {
                echo "<div class='col-md-4'>";
                echo "<div class='mission-card'>";
                echo "<h5>{$row['name']}</h5>";
                if (!empty($row['img_url'])) {
                    echo "<img src='{$row['img_url']}' alt='Mission Image' class='mission-image'>";
                } else {
                    echo "<p>No image available for this mission.</p>";
                }
                if(!empty($row['launch_date'])){echo "<p><strong>Launch Date:</strong> {$row['launch_date']}</p>";}
                else {echo '<p><strong>Launch Date: </strong>Yet to be decided</p>';}
                echo "<p><strong>Status:</strong> {$row['status']}</p>";
                
                
                echo "<a href='mission_details.php?id={$row['id']}' class='btn btn-primary'>View Details</a>";
                
                echo "</div>"; 
                echo "</div>"; 
            }
        } else {
            echo "<p>No missions found.</p>";
        }
        ?>
    </div>
</div>
<br><br><br><br>
<footer>
    <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>

</body>
</html>
