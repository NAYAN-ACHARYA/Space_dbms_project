<?php
include 'db_connect.php';

function getAllSatellites() {
    global $conn;
    $sql = "SELECT * FROM satellites";
    return $conn->query($sql);
}
?>
