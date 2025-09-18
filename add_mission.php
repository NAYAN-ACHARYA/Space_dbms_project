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
    $description = $_POST['description'];
    $launch_date = $_POST['launch_date'];
    $status = $_POST['status'];
    $space_center_id = $_POST['space_center_id'];

    $sql = "INSERT INTO missions (name, description, launch_date, status, space_center_id)
            VALUES ('$name', '$description', '$launch_date', '$status', '$space_center_id')";

    if ($conn->query($sql) === TRUE) {
        echo "New mission added successfully.";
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
        <h2>Add Mission</h2>
        <form method="POST" action="">
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Description:</label>
            <textarea name="description" required></textarea>
            
            <label>Launch Date:</label>
            <input type="date" name="launch_date" required>
            
            <label>Status:</label>
            <input type="text" name="status" required>
            
            <label>Space Center ID:</label>
            <input type="number" name="space_center_id" required>
            
            <input type="submit" value="Add Mission">
        </form>
        <button class="back-button" onclick="window.location.href='login.php'">Back to Login</button>
        <br><br>
</div>

<footer>
    <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
</footer>

</body>
</html>