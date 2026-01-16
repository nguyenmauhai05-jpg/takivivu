<?php
$host = "localhost";
$user = "root";
$pass = "123456";
$dbname = "takivivu";

// Connect to database
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Read and execute SQL file
$sqlFile = __DIR__ . '/database/skeleton_core_modules.sql';

if (!file_exists($sqlFile)) {
    die("SQL file not found: $sqlFile\n");
}

$sql = file_get_contents($sqlFile);

// Use multi_query to execute all statements at once
if (mysqli_multi_query($conn, $sql)) {
    echo "Executing SQL statements...\n";
    
    // Process all results
    do {
        // Store first result set
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
        
        // Check for errors
        if (mysqli_error($conn)) {
            echo "Error: " . mysqli_error($conn) . "\n";
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    
    echo "\nDatabase setup completed successfully!\n";
} else {
    echo "Error executing SQL: " . mysqli_error($conn) . "\n";
}

mysqli_close($conn);
?>
