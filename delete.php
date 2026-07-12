<?php
include "db.php";

$id = (int) $_GET["id"];

// Get the table IDs before deleting so we can free them
$result    = mysqli_query($conn, "SELECT table_id FROM reservations WHERE id = $id");
$row       = mysqli_fetch_assoc($result);
$table_ids = $row["table_id"] ? explode(",", $row["table_id"]) : [];

// Delete the reservation
mysqli_query($conn, "DELETE FROM reservations WHERE id = $id");

// Free all tables that belonged to this reservation
foreach ($table_ids as $tid) {
    mysqli_query($conn, "UPDATE tables_list SET status = 'Available' WHERE id = " . (int)$tid);
}

header("Location: index.php");
?>