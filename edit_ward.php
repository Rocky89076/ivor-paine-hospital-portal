<?php
// edit_ward.php — Update Ward Details
include 'security_check.php';
include 'header.php';

$wardName = $_GET['id'] ?? '';
$success = false;
$error   = '';

if (!$wardName) {
    header('Location: manage_wards.php');
    exit();
}

// ── Handle POST update ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_ward'])) {
    $capacity = trim($_POST['bed_capacity'] ?? '');
    $specId   = trim($_POST['specialty_id'] ?? '');

    if ($capacity === '' || $specId === '') {
        $error = 'Please fill in all fields.';
    } else {
        $sql = "UPDATE ward_record SET bedcapacity = ?, specialtyid = ? WHERE wardname = ?";
        $stmt = $db->executeQuery($sql, [(int)$capacity, (int)$specId, $wardName]);
        
        if ($stmt) {
            $success = true;
        } else {
            $error = 'Failed to update the ward records.';
        }
    }
}

// ── Fetch Current Data ──
$sql = "SELECT * FROM ward_record WHERE wardname = ?";
$stmt = $db->executeQuery($sql, [$wardName]);
$ward = $stmt ? sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) : null;

if (!$ward) {
    die("<div class='alert alert-error'>Ward not found.</div>");
}
?>

<div class="page-header">
    <h1>Edit Ward Record</h1>
    <p>Update configuration for <strong><?php echo htmlspecialchars($wardName); ?></strong>.</p>
</div>

<div class="form-card">
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><strong>Success!</strong> Ward details have been updated.</span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <span><strong>Error:</strong> <?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label for="ward_name">Ward Name (Primary Key)</label>
            <input
                type="text"
                id="ward_name"
                value="<?php echo htmlspecialchars($ward['wardname']); ?>"
                readonly
                style="background-color: #f1f3f5; cursor: not-allowed;"
            >
            <small style="color: var(--text-muted); font-size: 0.75rem;">Ward Name cannot be changed to maintain database integrity.</small>
        </div>

        <div class="form-group">
            <label for="bed_capacity">Bed Capacity</label>
            <input
                type="number"
                id="bed_capacity"
                name="bed_capacity"
                value="<?php echo htmlspecialchars($ward['bedcapacity']); ?>"
                min="1"
                required
            >
        </div>

        <div class="form-group">
            <label for="specialty_id">Specialty ID</label>
            <input
                type="number"
                id="specialty_id"
                name="specialty_id"
                value="<?php echo htmlspecialchars($ward['specialtyid']); ?>"
                min="1"
                required
            >
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" name="update_ward" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Save Changes
            </button>
            <a href="manage_wards.php" class="btn" style="background: #f1f3f5; color: #495057;">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
