<?php
// manage_wards.php — Administrative Ward Records
include 'security_check.php'; // Lock to Admin
include 'header.php';

$successMsg = '';
$errorMsg   = '';

// ── Handle Delete Request ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ward'])) {
    $wardName = $_POST['ward_name'] ?? '';
    
    if ($wardName) {
        $sql = "DELETE FROM ward_record WHERE wardname = ?";
        $stmt = $db->executeQuery($sql, [$wardName]);
        
        if ($stmt) {
            $successMsg = "Ward '$wardName' has been permanently deleted.";
        } else {
            $errors = $db->getErrors();
            $isFKConstraint = false;
            foreach ($errors as $error) {
                if ($error['SQLSTATE'] === '23000') {
                    $isFKConstraint = true;
                    break;
                }
            }
            
            if ($isFKConstraint) {
                $errorMsg = "Cannot delete: This Ward has active Care Units assigned to it.";
            } else {
                $errorMsg = "Database Error: Failed to delete the ward.";
            }
        }
    }
}

// ── Fetch Wards ──
$sql = "SELECT w.*, s.specialtyname 
        FROM ward_record w
        LEFT JOIN medical_specialty s ON w.specialtyid = s.specialtyid
        ORDER BY w.wardname";
$stmt = $db->executeQuery($sql);
$wards = $stmt ? $db->fetchAll($stmt) : [];
?>

<div class="page-header">
    <h1>Manage Ward Records</h1>
    <p>Administrative control for clinical ward allocations and capacities.</p>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span><?php echo htmlspecialchars($successMsg); ?></span>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert-error">
        <i class="fa-solid fa-circle-xmark"></i>
        <span><?php echo htmlspecialchars($errorMsg); ?></span>
    </div>
<?php endif; ?>

<div class="table-card">
    <div class="table-header-box" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <h3><i class="fa-solid fa-bed-pulse"></i> Registered Wards</h3>
            <a href="add_ward.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                <i class="fa-solid fa-plus"></i> New Ward
            </a>
        </div>
        
        <div style="position: relative; max-width: 300px; width: 100%;">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" id="tableSearch" placeholder="Search wards..." style="padding-left: 2.5rem; border-radius: 20px; background: rgba(0,0,0,0.03);">
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="sortable" style="position: relative; padding-right: 2rem;">Ward Name <i class="fa-solid fa-sort" style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.3;"></i></th>
                    <th class="sortable" style="position: relative; padding-right: 2rem;">Bed Capacity <i class="fa-solid fa-sort" style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.3;"></i></th>
                    <th class="sortable" style="position: relative; padding-right: 2rem;">Specialty <i class="fa-solid fa-sort" style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); opacity: 0.3;"></i></th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($wards) > 0): ?>
                    <?php foreach ($wards as $ward): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($ward['wardname']); ?></strong></td>
                            <td>
                                <span style="background: rgba(25, 118, 210, 0.1); color: #1976d2; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; font-size: 0.85rem;">
                                    <?php echo htmlspecialchars($ward['bedcapacity']); ?> Beds
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($ward['specialtyname'] ?? 'ID: ' . $ward['specialtyid']); ?></td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.5rem;">
                                    <a href="edit_ward.php?id=<?php echo urlencode($ward['wardname']); ?>" class="btn" style="background: #f1f3f5; color: #495057; padding: 0.5rem;" title="Edit Ward">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this ward? This action cannot be undone.');" style="display: inline;">
                                        <input type="hidden" name="ward_name" value="<?php echo htmlspecialchars($ward['wardname']); ?>">
                                        <button type="submit" name="delete_ward" class="btn" style="background: #fff5f5; color: #e03131; padding: 0.5rem;" title="Delete Ward">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            No wards found in the registry.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
