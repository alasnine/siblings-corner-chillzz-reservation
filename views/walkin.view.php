<?php include "views/partials/header.php"; ?>

<div class="main">
<div class="form-card">

    <h1>Walk-in</h1>
    <p class="subtitle">Date and time are recorded automatically</p>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name" placeholder="e.g. Maria Santos"
               value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>" required>

        <label>Number of Guests</label>
        <input type="number" name="num_guests" min="1" placeholder="e.g. 2"
               value="<?php echo isset($_POST['num_guests']) ? $_POST['num_guests'] : ''; ?>" required>

        <div class="toggle-section">
            <label>
                <input type="checkbox" id="combine_tables" name="combine_tables" onchange="toggleCombine()"
                       <?php echo isset($_POST['combine_tables']) ? 'checked' : ''; ?>>
                Combine multiple tables
            </label>
        </div>

        <div id="single-table-section" style="<?php echo isset($_POST['combine_tables']) ? 'display:none;' : ''; ?>">
            <label>Assign Table (optional)</label>
            <select name="single_table">
                <option value="">-- No table assigned --</option>
                <?php
                $tables_single = mysqli_query($conn, "SELECT * FROM tables_list WHERE status = 'Available' ORDER BY table_number ASC");
                while ($table = mysqli_fetch_assoc($tables_single)) {
                    $sel = (isset($_POST['single_table']) && $_POST['single_table'] == $table['id']) ? 'selected' : '';
                    echo "<option value='" . $table['id'] . "' " . $sel . ">Table " . $table['table_number'] . " (" . $table['capacity'] . " seats)</option>";
                }
                ?>
            </select>
        </div>

        <div id="multiple-table-section" style="<?php echo isset($_POST['combine_tables']) ? '' : 'display:none;'; ?>">
            <label>Select Tables to Combine</label>
            <div class="checkbox-group">
                <?php
                $tables_multi = mysqli_query($conn, "SELECT * FROM tables_list WHERE status = 'Available' ORDER BY table_number ASC");
                while ($table = mysqli_fetch_assoc($tables_multi)) {
                    $chk = (isset($_POST['table_id']) && in_array($table['id'], $_POST['table_id'])) ? 'checked' : '';
                    echo "<label class='checkbox-label'>
                            <input type='checkbox' name='table_id[]' value='" . $table['id'] . "' " . $chk . ">
                            Table " . $table['table_number'] . " (" . $table['capacity'] . " seats)
                          </label>";
                }
                ?>
            </div>
        </div>

        <?php if ($error != "") { ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php } ?>

        <button name="submit">Record Walk-in</button>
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