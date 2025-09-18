<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style3.css">
    <style>
        *{
            color:white;
        }
        body {
            height:700px;
            background-image: url('Earth.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
.apnoapno{
    display:flex;
    justify-content: center;
    align-items: center;
    height:70vh;
}
.contact-form {
    background-color: rgb(255,255,255,0.3);
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
    text-align: center;
}

.contact-form h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: white;
}

.form-group {
    margin-bottom: 15px;
    position: relative;
}

input[type="text"], input[type="email"], textarea {
    color: #000;
    width: 90%;
    padding: 10px 15px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    outline: none;
    transition: border-color 0.3s;
}

input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
    border-color: #007bff;
}

.apno {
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

.apno:hover {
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
    <div class="apnoapno">
    <div class="contact-form">
        <h2>Contact Us</h2>
        <form action="contact_check.php" method="POST">
            <div class="form-group">
                <input type="text" id="name" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea id="message" name="message" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <input type="submit" name="submit_contact" value="Send Message" class="apno"></button>
        </form>
    </div>
</div>
    <footer>
        <p>&copy; 2024 Space Research Organization. All rights reserved.</p>
    </footer>
</body>
</html>
