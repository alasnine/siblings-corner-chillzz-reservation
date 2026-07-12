<?php include "views/partials/header.php"; ?>

<div class="main">

    <h1>Records</h1>
    <p class="subtitle">Completed, cancelled, and no-show reservations — change status if misclicked</p>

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
                <form method="POST" action="/ReservationSystem/update_status.php" class="status-form">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <input type="hidden" name="table_id" value="<?php echo $row["table_id"]; ?>">
                    <input type="hidden" name="redirect" value="records">
                    <select name="status" onchange="this.form.submit()">
                        <option value="Ongoing"   <?php if ($row["status"] == "Ongoing")   echo "selected"; ?>>Ongoing</option>
                        <option value="No-show"   <?php if ($row["status"] == "No-show")   echo "selected"; ?>>No-show</option>
                        <option value="Completed" <?php if ($row["status"] == "Completed") echo "selected"; ?>>Completed</option>
                        <option value="Cancelled" <?php if ($row["status"] == "Cancelled") echo "selected"; ?>>Cancelled</option>
                    </select>
                </form>
            </td>
        </tr>

        <?php } ?>
    </table>
    </div>

</div>

<?php include "views/partials/footer.php"; ?>