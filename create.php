<?php
$title = "Add Reservation";

include "db.php";

$error = "";

if (isset($_POST["submit"])) {

    $name    = mysqli_real_escape_string($conn, $_POST["customer_name"]);
    $contact = mysqli_real_escape_string($conn, $_POST["contact_number"]);
    $date    = $_POST["reservation_date"];
    $time    = $_POST["reservation_time"];
    $guests  = (int) $_POST["num_guests"];
    $combine = isset($_POST["combine_tables"]) ? true : false;

    if ($combine) {
        // Staff selected multiple tables to combine
        $selected_tables = isset($_POST["table_id"]) ? $_POST["table_id"] : [];

        if (empty($selected_tables)) {
            $error = "Please select at least one table.";
        } else {
            // Build comma-separated IDs to use in SQL
            $ids_string = implode(",", array_map("intval", $selected_tables));

            // Get the total combined capacity of all selected tables
            $cap_result = mysqli_query($conn, "SELECT SUM(capacity) as total FROM tables_list WHERE id IN ($ids_string)");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $total_cap  = (int) $cap_row["total"];

            if ($guests > $total_cap) {
                $error = "Number of guests ($guests) exceeds combined table capacity ($total_cap seats).";
            } else {
                // Store table IDs as comma-separated string e.g. "3,5"
                $table_id_str = implode(",", $selected_tables);

                mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                     VALUES (\"$name\", \"$contact\", \"$date\", \"$time\", $guests, \"$table_id_str\", \"Reservation\")");

                // Mark each selected table as Occupied
                foreach ($selected_tables as $tid) {
                    mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = " . (int)$tid);
                }

                header("Location: index.php");
                exit();
            }
        }

    } else {
        // Single table selected (or none at all)
        $table_id = isset($_POST["single_table"]) && $_POST["single_table"] != "" ? (int)$_POST["single_table"] : 0;

        if ($table_id > 0) {
            // Check if guests fit in the selected table
            $cap_result = mysqli_query($conn, "SELECT capacity FROM tables_list WHERE id = $table_id");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $capacity   = (int) $cap_row["capacity"];

            if ($guests > $capacity) {
                $error = "Number of guests ($guests) exceeds table capacity ($capacity seats).";
            } else {
                mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                     VALUES (\"$name\", \"$contact\", \"$date\", \"$time\", $guests, \"$table_id\", \"Reservation\")");

                mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = $table_id");

                header("Location: index.php");
                exit();
            }

        } else {
            // No table assigned — reservation saved without a table
            mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                 VALUES (\"$name\", \"$contact\", \"$date\", \"$time\", $guests, NULL, \"Reservation\")");

            header("Location: index.php");
            exit();
        }
    }
}

require "views/create.view.php";
?>