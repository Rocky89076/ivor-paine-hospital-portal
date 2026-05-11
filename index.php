<?php
// index.php — Dashboard
include 'security_check.php';
include 'header.php';

// Fetch Statistics
$stats = [
    'wards'    => 0,
    'doctors'  => 0,
    'patients' => 0,
    'nurses'   => 0
];

// Helper to get count
function getCount($db, $table) {
    $sql = "SELECT COUNT(*) AS total FROM $table";
    $stmt = $db->executeQuery($sql);
    if ($stmt) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
    return 0;
}

$stats['wards']    = getCount($db, 'ward_record');
$stats['doctors']  = getCount($db, 'doctor');
$stats['patients'] = getCount($db, 'patient_registry');
$stats['nurses']   = getCount($db, 'nurse');

// Fetch Chart Data: Bed Capacity per Ward
$sqlChart = "SELECT wardname, bedcapacity AS numbeds FROM ward_record ORDER BY bedcapacity DESC";
$stmtChart = $db->executeQuery($sqlChart);
$chartData = [];
if ($stmtChart) {
    while ($row = sqlsrv_fetch_array($stmtChart, SQLSRV_FETCH_ASSOC)) {
        $chartData[] = [
            'name' => $row['wardname'],
            'beds' => (int)$row['numbeds']
        ];
    }
}
?>

<div class="page-header">
    <h1>Hospital Dashboard</h1>
    <p>Welcome back to the Ivor Paine Memorial Hospital administrative terminal.</p>
</div>

<!-- Quick Statistics Grid -->
<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-icon icon-red">
            <i class="fa-solid fa-hospital"></i>
        </div>
        <div class="stat-content">
            <h4>Total Wards</h4>
            <div class="number"><?php echo number_format($stats['wards']); ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon icon-blue">
            <i class="fa-solid fa-user-doctor"></i>
        </div>
        <div class="stat-content">
            <h4>Total Doctors</h4>
            <div class="number"><?php echo number_format($stats['doctors']); ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon icon-purple">
            <i class="fa-solid fa-user-nurse"></i>
        </div>
        <div class="stat-content">
            <h4>Total Nurses</h4>
            <div class="number"><?php echo number_format($stats['nurses']); ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-green">
            <i class="fa-solid fa-hospital-user"></i>
        </div>
        <div class="stat-content">
            <h4>Total Patients</h4>
            <div class="number"><?php echo number_format($stats['patients']); ?></div>
        </div>
    </div>
</div>

<div class="grid-stats" style="grid-template-columns: 2fr 1fr;">
    <!-- Welcome Banner / System Note -->
    <div style="background: linear-gradient(135deg, var(--primary-main), var(--primary-dark)); color: white; padding: 2.5rem; border-radius: 12px; box-shadow: var(--shadow-medium);">
        <h2 style="margin-bottom: 1rem; font-weight: 800;">Operational Overview</h2>
        <p style="opacity: 0.9; max-width: 600px; margin-bottom: 2rem;">
            The hospital systems are currently operating at optimal efficiency. All ward records and clinical staff data are synchronised with the central SQL Server instance.
        </p>
        <a href="explorer.php" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.4);">
            <i class="fa-solid fa-magnifying-glass"></i> Explore Data
        </a>
    </div>

    <!-- Quick Links -->
    <div class="table-card" style="padding: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-link"></i> Quick Actions</h3>
        <ul style="list-style: none;">
            <li style="margin-bottom: 1rem;">
                <a href="add_ward.php" style="color: var(--primary-light); font-weight: 600;">
                    <i class="fa-solid fa-circle-plus"></i> Register a New Ward
                </a>
            </li>
            <li style="margin-bottom: 1rem;">
                <a href="query1.php" style="color: var(--primary-light); font-weight: 600;">
                    <i class="fa-solid fa-file-invoice"></i> View Team Reports
                </a>
            </li>
            <li>
                <a href="explorer.php" style="color: var(--primary-light); font-weight: 600;">
                    <i class="fa-solid fa-table-list"></i> Database Explorer
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Animated Analytics Chart -->
<div class="table-card" style="margin-bottom: 3rem; padding: 2rem;">
    <h3 style="margin-bottom: 1.5rem; color: var(--primary-main);"><i class="fa-solid fa-chart-column"></i> Bed Capacity per Ward</h3>
    
    <div class="skeleton" id="chartSkeleton" style="height: 300px; width: 100%; border-radius: 8px;"></div>
    
    <div id="chartContainer" style="display: none; height: 300px; display: flex; align-items: flex-end; gap: 1rem; padding-top: 2rem; border-bottom: 2px solid var(--border-color); border-left: 2px solid var(--border-color); padding-left: 1rem;">
        <!-- Bars injected by JS -->
    </div>
    <div id="chartLabels" style="display: none; display: flex; gap: 1rem; padding-left: 1rem; margin-top: 0.5rem;">
        <!-- Labels injected by JS -->
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var chartData = <?php echo json_encode($chartData); ?>;
    var container = document.getElementById('chartContainer');
    var labelsContainer = document.getElementById('chartLabels');
    
    if (!chartData || chartData.length === 0) {
        document.getElementById('chartSkeleton').style.display = 'none';
        container.style.display = 'block';
        container.style.border = 'none';
        container.innerHTML = '<div style="width: 100%; text-align: center; color: var(--text-muted); padding: 2rem 0;">No data available to display chart.</div>';
        return;
    }
    
    var maxBeds = Math.max(...chartData.map(d => d.beds));
    
    // Simulate Loading
    setTimeout(function() {
        document.getElementById('chartSkeleton').style.display = 'none';
        container.style.display = 'flex';
        labelsContainer.style.display = 'flex';
        
        chartData.forEach((data, index) => {
            var heightPct = (data.beds / maxBeds) * 100;
            
            // Bar wrapper
            var barWrapper = document.createElement('div');
            barWrapper.style.flex = '1';
            barWrapper.style.display = 'flex';
            barWrapper.style.flexDirection = 'column';
            barWrapper.style.justifyContent = 'flex-end';
            barWrapper.style.alignItems = 'center';
            barWrapper.style.height = '100%';
            barWrapper.setAttribute('data-tooltip', data.name + ': ' + data.beds + ' beds');
            
            // Bar
            var bar = document.createElement('div');
            bar.style.width = '100%';
            bar.style.maxWidth = '50px';
            bar.style.background = 'linear-gradient(to top, var(--primary-main), var(--primary-light))';
            bar.style.borderRadius = '6px 6px 0 0';
            bar.style.height = '0%';
            bar.style.transition = 'height 1s cubic-bezier(0.22, 1, 0.36, 1) ' + (index * 0.1) + 's';
            
            // Value label
            var valLabel = document.createElement('span');
            valLabel.textContent = data.beds;
            valLabel.style.fontSize = '0.8rem';
            valLabel.style.fontWeight = '700';
            valLabel.style.marginBottom = '0.5rem';
            valLabel.style.opacity = '0';
            valLabel.style.transition = 'opacity 0.5s ease ' + (index * 0.1 + 0.5) + 's';
            
            barWrapper.appendChild(valLabel);
            barWrapper.appendChild(bar);
            container.appendChild(barWrapper);
            
            // X-Axis Label
            var label = document.createElement('div');
            label.style.flex = '1';
            label.style.textAlign = 'center';
            label.style.fontSize = '0.75rem';
            label.style.color = 'var(--text-muted)';
            label.style.whiteSpace = 'nowrap';
            label.style.overflow = 'hidden';
            label.style.textOverflow = 'ellipsis';
            label.textContent = data.name.substring(0, 10);
            label.setAttribute('title', data.name);
            labelsContainer.appendChild(label);
            
            // Trigger animation
            setTimeout(() => {
                bar.style.height = heightPct + '%';
                valLabel.style.opacity = '1';
            }, 50);
        });
    }, 800);
});
</script>

<?php include 'footer.php'; ?>
