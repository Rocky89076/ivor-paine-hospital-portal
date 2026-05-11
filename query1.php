<?php
// query1.php — Consultant Teams Report
include 'security_check.php';
include 'header.php';

$sql = "SELECT 
            c.firstname + ' ' + c.lastname AS [Consultant],
            d.firstname + ' ' + d.lastname AS [Team Doctor],
            d.[position] AS [Doctor Role]
        FROM doctor c
        JOIN doctor d ON c.staffno = d.consultantno
        WHERE c.[position] = 'Consultant'
        ORDER BY [Consultant]";

$stmt = $db->executeQuery($sql);
$rows = $stmt ? $db->fetchAll($stmt) : [];
?>

<div class="page-header">
    <h1>Consultant Teams</h1>
    <p>View clinical teams organised by their supervising consultant.</p>
</div>

<div class="table-card">
    <div class="table-header-box">
        <h3><i class="fa-solid fa-stethoscope"></i> Clinical Team Hierarchy</h3>
        <span style="font-size: 0.85rem; color: var(--text-muted);">
            Found <strong><?php echo count($rows); ?></strong> record(s)
        </span>
    </div>
    
    <div class="table-container">
        <?php if (count($rows) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">#</th>
                        <th>Consultant</th>
                        <th>Team Doctor</th>
                        <th>Doctor Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $currentConsultant = '';
                    $i = 0;
                    foreach ($rows as $row):
                        $i++;
                        $isNewGroup = ($row['Consultant'] !== $currentConsultant);
                        $currentConsultant = $row['Consultant'];
                    ?>
                    <tr <?php echo $isNewGroup && $i > 1 ? 'style="border-top: 2px solid var(--border-color);"' : ''; ?>>
                        <td style="color: var(--text-muted); font-weight: 500;"><?php echo $i; ?></td>
                        <td>
                            <?php if ($isNewGroup): ?>
                                <strong style="color: var(--primary-dark);"><?php echo htmlspecialchars($row['Consultant']); ?></strong>
                            <?php else: ?>
                                <span style="opacity: 0.3; margin-left: 0.5rem;"><i class="fa-solid fa-arrow-turn-up fa-rotate-90"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['Team Doctor']); ?></td>
                        <td>
                            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #f1f3f5; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: var(--primary-light);">
                                <?php echo htmlspecialchars($row['Doctor Role']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 3rem; text-align: center; color: var(--text-muted);">
                <i class="fa-solid fa-user-slash" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                No consultant team records found.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
