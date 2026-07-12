<?php include "views/partials/header.php"; ?>

<div class="main">
<div class="form-card">

    <h1>Edit Reservation</h1>
    <p class="subtitle">Update the booking details</p>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required>

        <label>Contact Number</label>
        <input type="text" name="contact_number" value="<?php echo htmlspecialchars($row['contact_number']); ?>">

        <label>Date</label>
        <input type="date" name="reservation_date" value="<?php echo $row['reservation_date']; ?>" required>

        <label>Time (1:00 PM - 11:00 PM)</label>
        <input type="time" name="reservation_time" min="13:00" max="23:00" value="<?php echo $row['reservation_time']; ?>" required>

        <label>Number of Guests</label>
        <input type="number" name="num_guests" value="<?php echo $row['num_guests']; ?>" min="1" required>

        <div class="toggle-section">
            <label>
                <input type="checkbox" id="combine_tables" name="combine_tables" onchange="toggleCombine()"
                       <?php echo count($old_table_ids) > 1 ? 'checked' : ''; ?>>
                Combine multiple tables
            </label>
        </div>

        <div id="single-table-section" style="<?php echo count($old_table_ids) > 1 ? 'display:none;' : ''; ?>">
            <label>Assign Table (optional)</label>
            <select name="single_table">
                <option value="">-- No table assigned --</option>
                <?php
                $tables_single = mysqli_query($conn, "SELECT * FROM tables_list ORDER BY table_number ASC");
                while ($table = mysqli_fetch_assoc($tables_single)) {
                    $sel = (count($old_table_ids) == 1 && $old_table_ids[0] == $table['id']) ? 'selected' : '';
                    echo "<option value='" . $table['id'] . "' " . $sel . ">Table " . $table['table_number'] . " (" . $table['capacity'] . " seats) — " . $table['status'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div id="multiple-table-section" style="<?php echo count($old_table_ids) > 1 ? '' : 'display:none;'; ?>">
            <label>Select Tables to Combine</label>
            <div class="checkbox-group">
                <?php
                $tables_multi = mysqli_query($conn, "SELECT * FROM tables_list ORDER BY table_number ASC");
                while ($table = mysqli_fetch_assoc($tables_multi)) {
                    $chk = in_array($table['id'], $old_table_ids) ? 'checked' : '';
                    echo "<label class='checkbox-label'>
                            <input type='checkbox' name='table_id[]' value='" . $table['id'] . "' " . $chk . ">
                            Table " . $table['table_number'] . " (" . $table['capacity'] . " seats) — " . $table['status'] . "
                          </label>";
                }
                ?>
            </div>
        </div>

        <?php if ($error != "") { ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php } ?>

        <button name="update">Update Reservation</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='/ReservationSystem/index.php'">Cancel</button>

    </form>
</div>
</div>

<script>
function toggleCombine() {
    var combine = document.getElementById('combine_tables').checked;
    document.getElementById('single-table-section').style.display = combine ? 'none' : 'block';
    document.getElementById('multiple-table-section').style.display = combine ? 'block' : 'none';
}
</script>

<?php include "views/partials/footer.php"; ?>