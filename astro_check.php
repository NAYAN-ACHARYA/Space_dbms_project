<?php
include 'db_connect.php';

function getAllAstronauts() {
    global $conn; 
    $sql = "
        SELECT 
            astronauts.name, 
            astronauts.nationality, 
            missions.name AS mission_name
        FROM astronauts
        LEFT JOIN missions ON astronauts.mission_id = missions.id
    ";
    return $conn->query($sql);
}
?>
