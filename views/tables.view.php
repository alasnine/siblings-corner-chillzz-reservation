<?php include "views/partials/header.php"; ?>

<div class="main">

    <h1>Table Overview</h1>
    <p class="subtitle">Manage table statuses and seat capacity</p>

    <!-- Add New Table -->
    <div class="add-table-form">
        <h3>Add New Table</h3>
        <form method="POST">
            <div class="add-table-row">
                <div class="form-group">
                    <label>Table Number</label>
                    <input type="number" name="new_table_number" value="<?php echo $next_table_number; ?>" readonly style="background-color:#333; cursor:not-allowed;">
                </div>
                <div class="form-group">
                    <label>Capacity (max 20)</label>
                    <input type="number" name="new_capacity" min="1" max="20" placeholder="e.g. 4" required>
                </div>
                <button name="add_table">Add Table</button>
            </div>
        </form>
    </div>

    <!-- Table Cards -->
    <div class="tables-grid">
    <?php while ($table = mysqli_fetch_assoc($tables)) { ?>

        <div class="table-card">
            <div class="table-number">Table <?php echo $table['table_number']; ?></div>
            <div class="table-capacity"><?php echo $table['capacity']; ?> seats</div>

            <div class="table-status">
                <?php if ($table['status'] == 'Available') { ?>
                    <span class="dot dot-available"></span> Available
                <?php } elseif ($table['status'] == 'Occupied') { ?>
                    <span class="dot dot-occupied"></span> Occupied
                <?php } else { ?>
                    <span class="dot dot-unavailable"></span> Unavailable
                <?php } ?>
            </div>

            <form method="POST">
                <input type="hidden" name="table_id" value="<?php echo $table['id']; ?>">
                <input type="hidden" name="change_status" value="1">
                <select name="status" onchange="this.form.submit()">
                    <option value="Available"    <?php if ($table['status'] == 'Available')    echo 'selected'; ?>>Available</option>
                    <option value="Occupied"     <?php if ($table['status'] == 'Occupied')     echo 'selected'; ?>>Occupied</option>
                    <option value="Unavailable"  <?php if ($table['status'] == 'Unavailable')  echo 'selected'; ?>>Unavailable</option>
                </select>
            </form>

            <div class="edit-capacity-toggle">
                <a href="javascript:void(0)" onclick="toggleEdit(<?php echo $table['id']; ?>)" class="btn btn-secondary">Edit Seats</a>

                <!-- Shown when Edit Seats is clicked — includes capacity form and delete button -->
                <div id="edit-<?php echo $table['id']; ?>" style="display:none; margin-top:10px;">

                    <form method="POST">
                        <input type="hidden" name="table_id" value="<?php echo $table['id']; ?>">
                        <input type="number" name="capacity" value="<?php echo $table['capacity']; ?>" min="1" max="20">
                        <button name="edit_capacity" style="width: 100%; margin-top: 4px;">Save</button>
                    </form>

                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete Table <?php echo $table['table_number']; ?>? Any reservations linked to it will have their table unassigned.')">
                        <input type="hidden" name="table_id" value="<?php echo $table['id']; ?>">
                        <button name="delete_table" style="background-color: transparent; color: #e05555; border: 1px solid #e05555; width: 100%; margin-top: 8px;">
                            Delete Table
                        </button>
                    </form>

                </div>
            </div>

        </div>

    <?php } ?>
    </div>

</div>

<script>
function toggleEdit(tableId) {
    var editDiv = document.getElementById('edit-' + tableId);
    if (editDiv.style.display === 'none') {
        editDiv.style.display = 'block';
    } else {
        editDiv.style.display = 'none';
    }
}
</script>

<?php include "views/partials/footer.php"; ?>