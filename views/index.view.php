<?php include "views/partials/header.php"; ?>

<div class="main">

    <div class="top-bar">
        <div>
            <h1>All Reservations</h1>
            <p class="subtitle">Manage all ongoing bookings and walk-ins</p>
        </div>
        <div class="top-bar-right">
            <a href="/ReservationSystem/walkin.php" class="btn btn-walkin">+ Walk-in</a>
            <a href="/ReservationSystem/create.php" class="btn btn-add">+ Reservation</a>
        </div>
    </div>

    <!-- table-wrapper allows horizontal scroll on small screens -->
    <div class="table-wrapper">
    <table>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Date</th>
            <th>Time</th>
            <th>Guests</th>
            <th>Table(s)</th>
            <th>Type</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {

            $table_ids     = $row["table_id"] ? explode(",", $row["table_id"]) : [];
            $table_numbers = [];

            foreach ($table_ids as $tid) {
                $t_result = mysqli_query($conn, "SELECT table_number FROM tables_list WHERE id = " . (int)$tid);
                $t_row    = mysqli_fetch_assoc($t_result);
                if ($t_row) {
                    $table_numbers[] = $t_row["table_number"];
                }
            }

            $table_display = !empty($table_numbers) ? "Table " . implode(", ", $table_numbers) : "—";
        ?>

        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row["customer_name"]); ?></td>
            <td><?php echo $row["contact_number"] != "" ? htmlspecialchars($row["contact_number"]) : "—"; ?></td>
            <td><?php echo date("M j, Y", strtotime($row["reservation_date"])); ?></td>
            <td><?php echo date("g:i A", strtotime($row["reservation_time"])); ?></td>
            <td><?php echo $row["num_guests"]; ?> pax</td>
            <td><?php echo $table_display; ?></td>
            <td>
                <?php if ($row["type"] == "Walk-in") { ?>
                    <span class="badge badge-walkin">Walk-in</span>
                <?php } else { ?>
                    <span class="badge badge-reservation">Reservation</span>
                <?php } ?>
            </td>
            <td>
                <!-- status-form class fixes the dropdown width -->
                <form method="POST" action="/ReservationSystem/update_status.php" class="status-form">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <input type="hidden" name="table_id" value="<?php echo $row["table_id"]; ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="Ongoing"  <?php if ($row["status"] == "Ongoing")  echo "selected"; ?>>Ongoing</option>
                        <option value="No-show"  <?php if ($row["status"] == "No-show")  echo "selected"; ?>>No-show</option>
                        <option value="Completed" <?php if ($row["status"] == "Completed") echo "selected"; ?>>Completed</option>
                        <option value="Cancelled" <?php if ($row["status"] == "Cancelled") echo "selected"; ?>>Cancelled</option>
                    </select>
                </form>
            </td>
            <td>
                <a class="edit" href="/ReservationSystem/edit.php?id=<?php echo $row["id"]; ?>">Edit</a>
                <a class="delete" href="/ReservationSystem/delete.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this reservation?')">Delete</a>
            </td>
        </tr>

        <?php } ?>
    </table>
    </div>

</div>

<?php include "views/partials/footer.php"; ?>