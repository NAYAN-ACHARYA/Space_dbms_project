<?php
include 'db_connect.php';

function getAllSpaceCenters() {
    global $conn;
    $sql = "SELECT * FROM space_centers";
    return $conn->query($sql);
}
?>
