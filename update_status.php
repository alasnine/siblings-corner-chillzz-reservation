<?php
include "db.php";

$id       = (int) $_POST["id"];
$status   = mysqli_real_escape_string($conn, $_POST["status"]);
$table_id = $_POST["table_id"];
$redirect = isset($_POST["redirect"]) ? $_POST["redirect"] : "index";

// Split table IDs in case multiple tables are combined e.g. "3,5" → [3, 5]
$table_ids = $table_id ? explode(",", $table_id) : [];

// Update the reservation status
mysqli_query($conn, "UPDATE reservations SET status = '$status' WHERE id = $id");

// If completed, cancelled, or no-show — free all assigned tables
if ($status == "Completed" || $status == "Cancelled" || $status == "No-show") {
    foreach ($table_ids as $tid) {
        mysqli_query($conn, "UPDATE tables_list SET status = 'Available' WHERE id = " . (int)$tid);
    }
}

// If changed back to Ongoing, mark all tables as Occupied again
if ($status == "Ongoing") {
    foreach ($table_ids as $tid) {
        mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = " . (int)$tid);
    }
}

// Redirect back to whichever page the staff was on
if ($redirect == "records") {
    header("Location: records.php");
} else {
    header("Location: index.php");
}
exit();
?>