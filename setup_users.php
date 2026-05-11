<?php
// setup_users.php — Database Migrator for Authentication
require_once 'Database.php';

$db = new Database();

echo "<h2>Ivor Paine Memorial Hospital — Security Setup</h2>";
echo "<p>Initialising authentication table and seeding default accounts...</p>";

// 1. Create user_accounts table
$sqlCreateTable = "
IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='user_accounts' AND xtype='U')
BEGIN
    CREATE TABLE user_accounts (
        account_id INT IDENTITY(1,1) PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL,
        reference_id VARCHAR(20) NULL -- Links to staffno or patientno
    );
END";

$stmtCreate = $db->executeQuery($sqlCreateTable);

if ($stmtCreate === false) {
    die("<p style='color:red;'>Error creating table: " . print_r($db->getErrors(), true) . "</p>");
} else {
    echo "<p style='color:green;'>✓ Table 'user_accounts' verified/created.</p>";
}

// 2. Prepare default admin user
$adminHash = password_hash('password123', PASSWORD_DEFAULT);
$checkAdminSql = "SELECT COUNT(*) AS count FROM user_accounts WHERE username = 'admin'";
$checkAdminStmt = $db->executeQuery($checkAdminSql);
$checkAdminResult = $db->fetchAll($checkAdminStmt);

if ($checkAdminResult[0]['count'] == 0) {
    $insertAdminSql = "INSERT INTO user_accounts (username, password_hash, role, reference_id) VALUES (?, ?, ?, ?)";
    if ($db->executeQuery($insertAdminSql, ['admin', $adminHash, 'admin', NULL])) {
        echo "<p style='color:green;'>✓ Default 'admin' user created successfully.</p>";
    } else {
        echo "<p style='color:red;'>✗ Failed to create 'admin': " . print_r($db->getErrors(), true) . "</p>";
    }
} else {
    echo "<p style='color:orange;'>! User 'admin' already exists. Skipping.</p>";
}

// 3. Dynamic Patient Sync (Auto-Provisioning)
echo "<h3>Auto-Provisioning Patient Accounts...</h3>";

$sqlPatients = "SELECT patientno FROM patient_registry";
$stmtPatients = $db->executeQuery($sqlPatients);

if ($stmtPatients) {
    $patients = $db->fetchAll($stmtPatients);
    $provisioned = 0;
    $skipped = 0;
    $failed = 0;
    
    $defaultPasswordHash = password_hash('password123', PASSWORD_DEFAULT);

    foreach ($patients as $patient) {
        $patientNo = $patient['patientno'];
        
        $checkUserSql = "SELECT COUNT(*) AS count FROM user_accounts WHERE username = ?";
        $checkUserStmt = $db->executeQuery($checkUserSql, [$patientNo]);
        $checkUserResult = $db->fetchAll($checkUserStmt);
        
        if ($checkUserResult[0]['count'] == 0) {
            $insertUserSql = "INSERT INTO user_accounts (username, password_hash, role, reference_id) VALUES (?, ?, ?, ?)";
            if ($db->executeQuery($insertUserSql, [$patientNo, $defaultPasswordHash, 'patient', $patientNo])) {
                $provisioned++;
            } else {
                $failed++;
            }
        } else {
            $skipped++;
        }
    }
    
    echo "<ul>";
    echo "<li><strong style='color:green;'>Provisioned:</strong> $provisioned accounts created.</li>";
    echo "<li><strong style='color:orange;'>Skipped:</strong> $skipped accounts already exist.</li>";
    if ($failed > 0) {
        echo "<li><strong style='color:red;'>Failed:</strong> $failed accounts failed to create.</li>";
    }
    echo "</ul>";
    
} else {
    echo "<p style='color:red;'>✗ Failed to fetch patients from registry.</p>";
}

echo "<hr><p>Setup complete. Please delete this file or restrict access for security.</p>";
?>
