<?php
$title = "Tables";

include "db.php";

// Get the next table number automatically based on the highest existing number
$max_result        = mysqli_query($conn, "SELECT MAX(table_number) as max_num FROM tables_list");
$max_row           = mysqli_fetch_assoc($max_result);
$next_table_number = $max_row["max_num"] ? $max_row["max_num"] + 1 : 1;

// Add a new table
if (isset($_POST["add_table"])) {
    $table_number = (int) $_POST["new_table_number"];
    $capacity     = (int) $_POST["new_capacity"];

    mysqli_query($conn, "INSERT INTO tables_list (table_number, capacity, status) VALUES ($table_number, $capacity, 'Available')");

    header("Location: tables.php");
    exit();
}

// Change a table's status (Available, Occupied, Under Maintenance)
if (isset($_POST["change_status"])) {
    $table_id = (int) $_POST["table_id"];
    $status   = mysqli_real_escape_string($conn, $_POST["status"]);

    mysqli_query($conn, "UPDATE tables_list SET status = '$status' WHERE id = $table_id");

    header("Location: tables.php");
    exit();
}

// Edit a table's seat capacity
if (isset($_POST["edit_capacity"])) {
    $table_id = (int) $_POST["table_id"];
    $capacity = (int) $_POST["capacity"];

    mysqli_query($conn, "UPDATE tables_list SET capacity = $capacity WHERE id = $table_id");

    header("Location: tables.php");
    exit();
}

// Delete a table
if (isset($_POST["delete_table"])) {
    $table_id = (int) $_POST["table_id"];

    // Find all reservations that have this table in their table_id
    $res = mysqli_query($conn, "SELECT id, table_id FROM reservations WHERE table_id IS NOT NULL");

    while ($row = mysqli_fetch_assoc($res)) {
        // Split stored IDs (e.g. "3,5") into an array
        $ids = explode(",", $row["table_id"]);

        if (in_array($table_id, $ids)) {
            // Remove just this table's ID from the list
            $new_ids = array_filter($ids, function($id) use ($table_id) {
                return (int)$id !== $table_id;
            });

            if (empty($new_ids)) {
                // No tables left — set to NULL
                mysqli_query($conn, "UPDATE reservations SET table_id = NULL WHERE id = " . $row["id"]);
            } else {
                // Other tables remain — save the rest
                $new_str = implode(",", $new_ids);
                mysqli_query($conn, "UPDATE reservations SET table_id = '$new_str' WHERE id = " . $row["id"]);
            }
        }
    }

    // Now delete the table itself
    mysqli_query($conn, "DELETE FROM tables_list WHERE id = $table_id");

    header("Location: tables.php");
    exit();
}

// Fetch all tables to display in the grid
$tables = mysqli_query($conn, "SELECT * FROM tables_list ORDER BY table_number ASC");

require "views/tables.view.php";
?>