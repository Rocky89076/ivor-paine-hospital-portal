<?php
// add_ward.php — Register a New Ward
include 'security_check.php';
include 'header.php';

$success = false;
$error   = '';

// ── Handle POST submission ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitise inputs
    $wardName    = trim($_POST['ward_name']    ?? '');
    $bedCapacity = trim($_POST['bed_capacity'] ?? '');
    $specialtyId = trim($_POST['specialty_id'] ?? '');

    // Validate
    if ($wardName === '' || $bedCapacity === '' || $specialtyId === '') {
        $error = 'All fields are required. Please fill in every field before submitting.';
    } elseif (!ctype_digit($bedCapacity) || (int)$bedCapacity < 1) {
        $error = 'Bed capacity must be a positive whole number.';
    } elseif (!ctype_digit($specialtyId) || (int)$specialtyId < 1) {
        $error = 'Specialty ID must be a positive whole number.';
    } else {
        // Parameterised INSERT — safe from SQL injection
        // Using verified column names from schema inspection
        $sql    = "INSERT INTO ward_record (wardname, bedcapacity, specialtyid) VALUES (?, ?, ?)";
        $params = [$wardName, (int)$bedCapacity, (int)$specialtyId];

        $stmt = $db->executeQuery($sql, $params);

        if ($stmt) {
            $success = true;
        } else {
            $errors = $db->getErrors();
            $isDuplicate = false;
            
            if ($errors) {
                foreach ($errors as $err) {
                    if ($err['code'] === 2627) {
                        $isDuplicate = true;
                        break;
                    }
                }
            }

            if ($isDuplicate) {
                $error = "A ward with the name '$wardName' already exists. Please use a unique ward name.";
            } else {
                $error = 'An unexpected database error occurred. Please try again.';
            }
        }
    }
}
?>

<div class="page-header">
    <h1>Register New Ward</h1>
    <p>Add a new clinical ward record to the hospital database.</p>
</div>

<div class="form-card">
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><strong>Success!</strong> The ward "<?php echo htmlspecialchars($wardName); ?>" has been registered.</span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <span><strong>Submission Failed:</strong> <?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_ward.php" autocomplete="off">
        <div class="form-group">
            <label for="ward_name">Ward Name</label>
            <input
                type="text"
                id="ward_name"
                name="ward_name"
                placeholder="e.g. Cardiology Wing A"
                value="<?php echo htmlspecialchars($_POST['ward_name'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="bed_capacity">Bed Capacity</label>
            <input
                type="number"
                id="bed_capacity"
                name="bed_capacity"
                placeholder="e.g. 30"
                min="1"
                value="<?php echo htmlspecialchars($_POST['bed_capacity'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="specialty_id">Specialty ID</label>
            <input
                type="number"
                id="specialty_id"
                name="specialty_id"
                placeholder="e.g. 5"
                min="1"
                value="<?php echo htmlspecialchars($_POST['specialty_id'] ?? ''); ?>"
                required
            >
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add Ward
            </button>
            <a href="index.php" class="btn" style="background: #eee; color: #333;">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
