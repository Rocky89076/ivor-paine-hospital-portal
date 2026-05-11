<?php
// db_connect.php

// 1. Define your Server Name. 
// Usually, local SQL Server Express instances are named like this:
$serverName = "localhost\SQLEXPRESS"; 

// 2. Define the connection options
$connectionOptions = array(
    "Database" => "IvorPaineDB", // Make sure this perfectly matches your SSMS database name
    "Uid" => "", // Leave blank if you use Windows Authentication to log into SSMS
    "PWD" => ""  // Leave blank if you use Windows Authentication
);

// 3. Attempt the connection using the driver you just installed
$conn = sqlsrv_connect($serverName, $connectionOptions);

// 4. Check if it worked
if ($conn === false) {
    echo "Connection could not be established.<br />";
    die(print_r(sqlsrv_errors(), true)); // Prints the exact error if it fails
} else {
    echo "Connection established successfully!";
}
?>