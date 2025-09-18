<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="add.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .back-button {
    display: block;
    width: 200px;
    margin: 20px auto;
    padding: 10px;
    font-size: 18px;
    color: #fff;
    background-color: #555;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.back-button:hover {
    background-color: #333;
}

    </style>
</head>
<body>
    
<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $established_date = $_POST['established_date'];

    $sql = "INSERT INTO space_centers (name, location, established_date)
            VALUES ('$name', '$location', '$established_date')";

    if ($conn->query($sql) === TRUE) {
        echo "New space center added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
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
<div class="form-container">
        <h2>Add Space Center</h2>
        <form method="POST" action="">
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Location:</label>
            <input type="text" name="location" required>
            
            <label>Established Date:</label>
            <input type="date" name="established_date" required>
            
            <input type="submit" value="Add Space Center">
        </form>
        <button class="back-button" onclick="window.location.href='login.php'">Back to Login</button>
        <br><br>
</div>
<br><br>
<footer>
    <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>

</body>
</html>