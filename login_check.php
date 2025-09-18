<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
    text-align: center;
    margin-top: 50px;
}

button {
    display: block;
    width: 200px;
    margin: 10px auto;
    padding: 10px;
    font-size: 18px;
    color: #fff;
    background-color:blue;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #45a049;
}

</style>
</head>
<body>
<header>
        <h1>Welcome to Space Research Organization</h1>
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
<footer>
    <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>
    
<?php
include 'db_connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            session_start();
            $_SESSION['username'] = $username;
            echo '<div class="container">';
            echo '<h2>Welcome, ' . htmlspecialchars($username) . '!</h2>';
            echo '<button onclick="window.location.href=\'add_mission.php\'">Missions</button>';
            echo '<button onclick="window.location.href=\'add_satellites.php\'">Satellites</button>';
            echo '<button onclick="window.location.href=\'add_space_center.php\'">Space Centers</button>';
            echo '<button onclick="window.location.href=\'add_astronaut.php\'">Astronauts</button>';
            echo '</div>';
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found.";
    }
}

?>

</body>
</html>
