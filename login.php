<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <!-- <link rel="stylesheet" href="style2.css"> -->
    <style>
        h2,p{
            color:white;
        }
        body {
            height:700px;
            background-image: url('Earth.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
.sujal{
    display:flex;
    justify-content:center;
    align-items: center;
    height:56vh;
}
.signup-form {
    background-color: rgb(255,255,255,0.3);
    padding: 29px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
}


.signup-form h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: white;
}


.form-group {
    margin-bottom: 15px;
    position: relative;
}


input[type="text"], input[type="password"] {
    width: 90%;
    padding: 10px 15px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    outline: none;
    transition: border-color 0.3s;
}


input[type="text"]:focus, input[type="password"]:focus {
    border-color: #007bff;
}


.bttn {
    width: 96%;
    padding: 12px;
    font-size: 16px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}


.bttn:hover {
    background-color: #0056b3;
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
    <div class="sujal">
    <div class="signup-form">
        <h2>Sign Up</h2>
        <form action="login_check.php" method="POST">
            <div class="form-group">
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <input type="submit" name="login" value="Login" class="bttn">
        </form>
    </div>
</div>
    <footer>
        <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
    </footer>
</body>
</html>
