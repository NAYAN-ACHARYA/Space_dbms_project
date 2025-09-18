<?php
include 'db_connect.php';

if (isset($_POST['submit_contact'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
    
    
    ob_start();
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Contact Status</title>
        <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
        <style>
            body {
                background-color: #f4f4f4;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .message-container {
                background-color: #fff;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                text-align: center;
                max-width: 500px;
                width: 100%;
            }
            .message-container h1 {
                font-size: 1.8rem;
                color: #28a745;
                margin-bottom: 20px;
            }
            .message-container p {
                font-size: 1.2rem;
                color: #333;
            }
            .btn {
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class='message-container'>";
        
    if ($conn->query($sql) === TRUE) {
        echo "
            <h1>Thank You!</h1>
            <p>Your message has been sent successfully.</p>
            <a href='contact.php' class='btn btn-primary'>Back to Contact Page</a>";
    } else {
        echo "
            <h1 style='color: #dc3545;'>Oops!</h1>
            <p>Something went wrong: " . htmlspecialchars($conn->error) . "</p>
            <a href='contact.php' class='btn btn-danger'>Try Again</a>";
    }
    
    echo "
        </div>
    </body>
    </html>";
    ob_end_flush();
}
?>
