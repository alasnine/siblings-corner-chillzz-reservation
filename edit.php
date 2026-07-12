<?php
$title = "Edit Reservation";

include "db.php";

// Get the ID from the URL e.g. edit.php?id=3
$id = (int) $_GET["id"];

// Fetch the existing reservation so we can pre-fill the form
$result = mysqli_query($conn, "SELECT * FROM reservations WHERE id = $id");
$row    = mysqli_fetch_assoc($result);

// Get the old table IDs (could be comma-separated like "3,5")
$old_table_ids = $row["table_id"] ? explode(",", $row["table_id"]) : [];

$error = "";

if (isset($_POST["update"])) {

    $name    = mysqli_real_escape_string($conn, $_POST["customer_name"]);
    $contact = mysqli_real_escape_string($conn, $_POST["contact_number"]);
    $date    = $_POST["reservation_date"];
    $time    = $_POST["reservation_time"];
    $guests  = (int) $_POST["num_guests"];
    $combine = isset($_POST["combine_tables"]) ? true : false;

    if ($combine) {
        $new_table_ids = isset($_POST["table_id"]) ? $_POST["table_id"] : [];

        if (empty($new_table_ids)) {
            $error = "Please select at least one table.";
        } else {
            $ids_string = implode(",", array_map("intval", $new_table_ids));

            $cap_result = mysqli_query($conn, "SELECT SUM(capacity) as total FROM tables_list WHERE id IN ($ids_string)");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $total_cap  = (int) $cap_row["total"];

            if ($guests > $total_cap) {
                $error = "Number of guests ($guests) exceeds combined table capacity ($total_cap seats).";
            } else {
                $table_id_str = implode(",", $new_table_ids);

                mysqli_query($conn, "UPDATE reservations SET
                    customer_name = \"$name\",
                    contact_number = \"$contact\",
                    reservation_date = \"$date\",
                    reservation_time = \"$time\",
                    num_guests = $guests,
                    table_id = \"$table_id_str\"
                    WHERE id = $id");

                // Free the old tables
                foreach ($old_table_ids as $tid) {
                    mysqli_query($conn, "UPDATE tables_list SET status = 'Available' WHERE id = " . (int)$tid);
                }

                // Occupy the new tables
                foreach ($new_table_ids as $tid) {
                    mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = " . (int)$tid);
                }

                header("Location: index.php");
                exit();
            }
        }

    } else {
        $new_table_id = isset($_POST["single_table"]) && $_POST["single_table"] != "" ? (int)$_POST["single_table"] : 0;

        if ($new_table_id > 0) {
            $cap_result = mysqli_query($conn, "SELECT capacity FROM tables_list WHERE id = $new_table_id");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $capacity   = (int) $cap_row["capacity"];

            if ($guests > $capacity) {
                $error = "Number of guests ($guests) exceeds table capacity ($capacity seats).";
            } else {
                mysqli_query($conn, "UPDATE reservations SET
                    customer_name = \"$name\",
                    contact_number = \"$contact\",
                    reservation_date = \"$date\",
                    reservation_time = \"$time\",
                    num_guests = $guests,
                    table_id = \"$new_table_id\"
                    WHERE id = $id");

                // Free old tables, occupy new one
                foreach ($old_table_ids as $tid) {
                    mysqli_query($conn, "UPDATE tables_list SET status = 'Available' WHERE id = " . (int)$tid);
                }

                mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = $new_table_id");

                header("Location: index.php");
                exit();
            }

        } else {
            // No table assigned
            mysqli_query($conn, "UPDATE reservations SET
                customer_name = \"$name\",
                contact_number = \"$contact\",
                reservation_date = \"$date\",
                reservation_time = \"$time\",
                num_guests = $guests,
                table_id = NULL
                WHERE id = $id");

            // Free all old tables
            foreach ($old_table_ids as $tid) {
                mysqli_query($conn, "UPDATE tables_list SET status = 'Available' WHERE id = " . (int)$tid);
            }

            header("Location: index.php");
            exit();
        }
    }
}

require "views/edit.view.php";
?>