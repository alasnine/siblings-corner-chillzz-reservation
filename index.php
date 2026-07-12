<?php
$title = "Reservations";

include "db.php";

// Get all ongoing reservations, ordered by date
$result = mysqli_query($conn, "SELECT * FROM reservations WHERE status = 'Ongoing' ORDER BY reservation_date ASC");

require "views/index.view.php";
?>