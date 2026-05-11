<?php
// explorer.php — Dynamic Database Explorer
include 'security_check.php';
include 'header.php';

// 1. Whitelist of allowed tables for security
$whitelist = [
    'medical_specialty',
    'patient_complaint',
    'medical_treatment',
    'ward_record',
    'care_unit',
    'doctor',
    'nurse',
    'patient_registry',
    'medical_history',
    'professional_experience',
    'performance_review'
];

$selectedTable = $_GET['table'] ?? '';
$rows = [];
$columns = [];
$error = '';

if ($selectedTable !== '') {
    if (in_array($selectedTable, $whitelist)) {
        $sql = "SELECT * FROM $selectedTable";
        $stmt = $db->executeQuery($sql);
        
        if ($stmt) {
            // Get Column Names dynamically
            foreach (sqlsrv_field_metadata($stmt) as $field) {
                $columns[] = $field['Name'];
            }
            // Fetch all rows
            $rows = $db->fetchAll($stmt);
        } else {
            $error = "Failed to retrieve data from $selectedTable.";
        }
    } else {
        $error = "Access denied: Table '$selectedTable' is not in the authorised list.";
        $selectedTable = '';
    }
}
?>

<div class="page-header">
    <h1>Database Explorer</h1>
    <p>Select a table to view clinical and administrative records in real-time.</p>
</div>

<!-- Table Selection -->
<div class="table-card" style="margin-bottom: 2rem; padding: 1.5rem;">
    <form method="GET" action="explorer.php" style="display: flex; align-items: flex-end; gap: 1rem;">
        <div class="form-group" style="margin-bottom: 0; flex-grow: 1; max-width: 400px;">
            <label for="table">Select Table to Explore</label>
            <select name="table" id="table" onchange="this.form.submit()">
                <option value="">-- Choose a table --</option>
                <?php foreach ($whitelist as $table): ?>
                    <option value="<?php echo $table; ?>" <?php echo $selectedTable == $table ? 'selected' : ''; ?>>
                        <?php echo ucwords(str_replace('_', ' ', $table)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-sync"></i> Refresh
        </button>
    </form>
</div>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?php echo htmlspecialchars($error); ?></span>
    </div>
<?php endif; ?>

<?php if ($selectedTable): ?>
    <div class="table-card">
        <div class="table-header-box" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center;">
            <div style="flex: 1;">
                <h3><i class="fa-solid fa-table"></i> Records for: <?php echo ucwords(str_replace('_', ' ', $selectedTable)); ?></h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">
                    Found <strong><?php echo count($rows); ?></strong> record(s)
                </span>
            </div>
            
            <div style="position: relative; max-width: 300px; width: 100%;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                <input type="text" id="tableSearch" placeholder="Search records..." style="padding-left: 2.5rem; border-radius: 20px; background: rgba(0,0,0,0.03);">
            </div>
        </div>
        
        <div class="table-container">
            <?php if (count($rows) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($columns as $col): ?>
                                <th class="sortable" style="position: relative; padding-right: 2rem;">
                                    <?php echo htmlspecialchars($col); ?>
                                    <i class="fa-solid fa-sort" style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.3;"></i>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <?php foreach ($columns as $col): ?>
                                    <td><?php echo htmlspecialchars($row[$col] ?? ''); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 3rem; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-folder-open" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                    No data found in this table.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Empty State -->
    <div style="padding: 4rem; text-align: center; background: #fff; border-radius: 12px; border: 2px dashed var(--border-color);">
        <i class="fa-solid fa-database" style="font-size: 3rem; color: var(--border-color); margin-bottom: 1rem;"></i>
        <h3 style="color: var(--text-muted);">No Table Selected</h3>
        <p style="color: var(--text-muted); opacity: 0.7;">Please select a database table from the dropdown above to begin exploring.</p>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
