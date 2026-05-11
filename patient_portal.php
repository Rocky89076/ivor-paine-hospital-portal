<?php
// patient_portal.php — Restricted Patient View
session_start();

// Security: Only 'patient' role allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit();
}

require_once 'Database.php';
$db = new Database();

$patientNo = $_SESSION['reference_id'] ?? '';

// 1. Fetch Patient Details
$sqlDetails = "SELECT * FROM patient_registry WHERE TRIM(patientno) = TRIM(?)";
$stmtDetails = $db->executeQuery($sqlDetails, [$patientNo]);
$patient = $stmtDetails ? sqlsrv_fetch_array($stmtDetails, SQLSRV_FETCH_ASSOC) : null;

$calculatedAge = '';
$formattedDob = 'N/A';
$formattedAdmitted = 'N/A';

if ($patient) {
    if (!empty($patient['dateofbirth'])) {
        try {
            $dobObj = $patient['dateofbirth'] instanceof DateTime ? $patient['dateofbirth'] : new DateTime($patient['dateofbirth']);
            $formattedDob = $dobObj->format('M j, Y');
            $now = new DateTime('today');
            $calculatedAge = $now->diff($dobObj)->y . ' years old';
        } catch (Exception $e) {}
    }
    if (!empty($patient['dateadmitted'])) {
        try {
            $admObj = $patient['dateadmitted'] instanceof DateTime ? $patient['dateadmitted'] : new DateTime($patient['dateadmitted']);
            $formattedAdmitted = $admObj->format('M j, Y');
        } catch (Exception $e) {}
    }
}


if (!$patient) {
    $patient = [
        'patientname' => 'Unlinked Account',
        'patientno'   => 'Not Found',
        'address'   => 'Please contact admin.',
        'telno'     => 'N/A',
        'doc_fname' => 'Not Assigned',
        'doc_lname' => ''
    ];
} else {
    // 2. The Graceful Doctor Fetch
    $docId = $patient['staffno'] ?? $patient['consultantno'] ?? $patient['doctorno'] ?? null;
    
    $patient['doc_fname'] = 'Not Assigned';
    $patient['doc_lname'] = '';
    
    if ($docId) {
        $sqlDoc = "SELECT firstname, lastname FROM doctor WHERE TRIM(staffno) = TRIM(?)";
        $stmtDoc = $db->executeQuery($sqlDoc, [$docId]);
        if ($stmtDoc) {
            $doc = sqlsrv_fetch_array($stmtDoc, SQLSRV_FETCH_ASSOC);
            if ($doc) {
                $patient['doc_fname'] = $doc['firstname'];
                $patient['doc_lname'] = $doc['lastname'];
            }
        }
    }
}

// 2. Fetch Medical History
$sqlHistory = "
    SELECT mh.datetreatmentstarted, mh.datetreatmentended, mt.description AS treatment_desc, pc.description AS complaint_desc 
    FROM medical_history mh
    LEFT JOIN medical_treatment mt ON mh.treatmentcode = mt.treatmentcode
    LEFT JOIN patient_complaint pc ON mh.complaintcode = pc.complaintcode
    WHERE TRIM(mh.patientno) = TRIM(?) 
    ORDER BY mh.datetreatmentstarted DESC
";
$stmtHistory = $db->executeQuery($sqlHistory, [$patientNo]);
$historyRows = $stmtHistory ? $db->fetchAll($stmtHistory) : [];

include 'header.php'; // Note: header.php handles Sidebar/Layout

// Safe Fallbacks for Display
$patientName = $patient['patientname'] ?? 'Unknown Patient';
?>



<div class="page-header">
    <h1>Patient Personal Portal</h1>
    <p>Secure clinical record for <strong><?php echo htmlspecialchars($patientName); ?></strong>.</p>
</div>

<div class="grid-stats">
    <!-- Identity Card -->
    <div class="table-card" style="padding: 2rem; display: flex; flex-direction: column; gap: 1rem;">
        <h3 style="color: var(--primary-main);"><i class="fa-solid fa-address-card"></i> Personal Details</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
            <div>
                <label style="color: var(--text-muted); display: block; font-size: 0.75rem; text-transform: uppercase;">Patient Number</label>
                <span style="font-weight: 700;"><?php echo htmlspecialchars($patient['patientno'] ?? 'N/A'); ?></span>
            </div>
            <div>
                <label style="color: var(--text-muted); display: block; font-size: 0.75rem; text-transform: uppercase;">Date of Birth</label>
                <span>
                    <?php echo htmlspecialchars($formattedDob); ?>
                    <?php if ($calculatedAge): ?>
                        <span style="color: var(--text-muted); font-size: 0.85rem; margin-left: 0.5rem;">(<?php echo htmlspecialchars($calculatedAge); ?>)</span>
                    <?php endif; ?>
                </span>
            </div>
            <div>
                <label style="color: var(--text-muted); display: block; font-size: 0.75rem; text-transform: uppercase;">Admission Date</label>
                <span><?php echo htmlspecialchars($formattedAdmitted); ?></span>
            </div>
            <div>
                <label style="color: var(--text-muted); display: block; font-size: 0.75rem; text-transform: uppercase;">Current Location</label>
                <?php 
                if (!empty($patient['careunitno']) && !empty($patient['bedno'])) {
                    echo '<span style="background: rgba(25, 118, 210, 0.1); color: #1976d2; padding: 0.2rem 0.6rem; border-radius: 12px; font-weight: 600; font-size: 0.85rem;">Care Unit: ' . htmlspecialchars($patient['careunitno']) . ' | Bed: ' . htmlspecialchars($patient['bedno']) . '</span>';
                } else {
                    echo '<span style="color: var(--primary-main); font-weight: 600; font-size: 0.9rem;">Outpatient / Discharged</span>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Assigned Physician -->
    <div class="table-card" style="padding: 2rem; background: linear-gradient(to bottom right, #fff, #fff5f5);">
        <h3 style="color: var(--primary-main);"><i class="fa-solid fa-user-doctor"></i> Lead Physician</h3>
        <div style="text-align: center; margin-top: 1.5rem;">
            <div style="width: 64px; height: 64px; background: #ffebee; color: var(--primary-main); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                <i class="fa-solid fa-user-md"></i>
            </div>
            <h4 style="font-size: 1.2rem;"><?php echo htmlspecialchars(($patient['doc_fname'] ?? 'TBD') . ' ' . ($patient['doc_lname'] ?? '')); ?></h4>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.25rem;">Responsible for your primary care plan.</p>
        </div>
    </div>
</div>

<!-- Medical History Timeline -->
<div class="table-card" style="margin-top: 2rem;">
    <div class="table-header-box">
        <h3><i class="fa-solid fa-clock-rotate-left"></i> Medical History Timeline</h3>
        <span style="font-size: 0.8rem; color: var(--text-muted);">Confidential Clinical Pathway</span>
    </div>
    
    <div style="padding: 1.5rem;">
        <?php if (count($historyRows) > 0): ?>
            <div class="timeline-container skeleton" id="timelineSkeleton">
                <!-- Skeleton Loader Nodes -->
                <div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content" style="height: 100px;"></div></div>
                <div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content" style="height: 100px;"></div></div>
            </div>

            <div class="timeline-container" id="timelineContent" style="display: none;">
                <?php foreach ($historyRows as $row): ?>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <?php 
                                $formattedHistoryDate = $row['datetreatmentstarted'];
                                if ($formattedHistoryDate instanceof DateTime) {
                                    $formattedHistoryDate = $formattedHistoryDate->format('M j, Y');
                                } else if (is_string($formattedHistoryDate) && !empty($formattedHistoryDate)) {
                                    try {
                                        $formattedHistoryDate = (new DateTime($formattedHistoryDate))->format('M j, Y');
                                    } catch (Exception $e) {}
                                }
                                
                                $formattedEndedDate = $row['datetreatmentended'] ? ' — ' : '';
                                if ($row['datetreatmentended'] instanceof DateTime) {
                                    $formattedEndedDate .= $row['datetreatmentended']->format('M j, Y');
                                } else if (is_string($row['datetreatmentended']) && !empty($row['datetreatmentended'])) {
                                    try {
                                        $formattedEndedDate .= (new DateTime($row['datetreatmentended']))->format('M j, Y');
                                    } catch (Exception $e) {}
                                }
                            ?>
                            <span class="timeline-date"><i class="fa-solid fa-calendar-day"></i> <?php echo htmlspecialchars($formattedHistoryDate . $formattedEndedDate); ?></span>
                            <h4 style="margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--primary-main);">
                                Clinical Record
                            </h4>
                            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 200px; background: rgba(0,0,0,0.03); padding: 1rem; border-radius: 8px;">
                                    <span style="display: block; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.25rem;">Primary Complaint</span>
                                    <span style="font-style: italic; font-size: 0.95rem;"><?php echo htmlspecialchars($row['complaint_desc'] ?? 'Routine Check-up'); ?></span>
                                </div>
                                <div style="flex: 1; min-width: 200px; background: rgba(0,0,0,0.03); padding: 1rem; border-radius: 8px;">
                                    <span style="display: block; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.25rem;">Treatment Plan</span>
                                    <span style="font-size: 0.95rem; line-height: 1.4;"><?php echo nl2br(htmlspecialchars($row['treatment_desc'] ?? 'No treatment specified.')); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <script>
                // Skeleton loading simulation
                setTimeout(function() {
                    document.getElementById('timelineSkeleton').style.display = 'none';
                    document.getElementById('timelineContent').style.display = 'block';
                }, 600);
            </script>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                <i class="fa-solid fa-file-medical" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <p>No medical history records found for your account.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
