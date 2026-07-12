<?php
$title = "Walk-in";

include "db.php";

$error = "";

if (isset($_POST["submit"])) {

    $name    = mysqli_real_escape_string($conn, $_POST["customer_name"]);
    $guests  = (int) $_POST["num_guests"];
    $combine = isset($_POST["combine_tables"]) ? true : false;

    // Date and time are set automatically — no need for staff to input
    $date = date("Y-m-d");
    $time = date("H:i:s");

    if ($combine) {
        $selected_tables = isset($_POST["table_id"]) ? $_POST["table_id"] : [];

        if (empty($selected_tables)) {
            $error = "Please select at least one table.";
        } else {
            $ids_string = implode(",", array_map("intval", $selected_tables));

            $cap_result = mysqli_query($conn, "SELECT SUM(capacity) as total FROM tables_list WHERE id IN ($ids_string)");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $total_cap  = (int) $cap_row["total"];

            if ($guests > $total_cap) {
                $error = "Number of guests ($guests) exceeds combined table capacity ($total_cap seats).";
            } else {
                $table_id_str = implode(",", $selected_tables);

                // Contact number is empty for walk-ins
                mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                     VALUES (\"$name\", \"\", \"$date\", \"$time\", $guests, \"$table_id_str\", \"Walk-in\")");

                foreach ($selected_tables as $tid) {
                    mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = " . (int)$tid);
                }

                header("Location: index.php");
                exit();
            }
        }

    } else {
        $table_id = isset($_POST["single_table"]) && $_POST["single_table"] != "" ? (int)$_POST["single_table"] : 0;

        if ($table_id > 0) {
            $cap_result = mysqli_query($conn, "SELECT capacity FROM tables_list WHERE id = $table_id");
            $cap_row    = mysqli_fetch_assoc($cap_result);
            $capacity   = (int) $cap_row["capacity"];

            if ($guests > $capacity) {
                $error = "Number of guests ($guests) exceeds table capacity ($capacity seats).";
            } else {
                mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                     VALUES (\"$name\", \"\", \"$date\", \"$time\", $guests, \"$table_id\", \"Walk-in\")");

                mysqli_query($conn, "UPDATE tables_list SET status = 'Occupied' WHERE id = $table_id");

                header("Location: index.php");
                exit();
            }

        } else {
            mysqli_query($conn, "INSERT INTO reservations (customer_name, contact_number, reservation_date, reservation_time, num_guests, table_id, type)
                                 VALUES (\"$name\", \"\", \"$date\", \"$time\", $guests, NULL, \"Walk-in\")");

            header("Location: index.php");
            exit();
        }
    }
}

require "views/walkin.view.php";
?>