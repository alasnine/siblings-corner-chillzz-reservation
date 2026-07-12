<?php
$title = "Records";

include "db.php";

// Fetch only completed and cancelled reservations
$result = mysqli_query($conn, "SELECT * FROM reservations WHERE status = 'Completed' OR status = 'Cancelled' ORDER BY reservation_date DESC");

require "views/records.view.php";
?>