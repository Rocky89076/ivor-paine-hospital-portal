<?php
require_once 'Database.php';
$db = new Database();

$tables = ['medical_history', 'medical_treatment', 'patient_complaint', 'patient_registry'];
foreach ($tables as $table) {
    echo "TABLE: $table\n";
    $stmt = $db->executeQuery("SELECT * FROM $table");
    if ($stmt) {
        foreach (sqlsrv_field_metadata($stmt) as $field) {
            echo " - " . $field['Name'] . "\n";
        }
    } else {
        echo " - Error or does not exist\n";
    }
    echo "\n";
}
