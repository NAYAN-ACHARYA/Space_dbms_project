<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $astronautId = intval($_GET['id']);

    $sql = "DELETE FROM astronauts WHERE id = $astronautId";
    if ($conn->query($sql) === TRUE) {
        header("Location: astronauts.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
