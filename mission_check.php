<?php
include 'db_connect.php';

function getAllMissions() {
    global $conn;
    $sql = "SELECT * FROM missions";
    return $conn->query($sql);
}
?>
