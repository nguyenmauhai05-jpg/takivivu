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

// SQL files to execute
$sqlFiles = [
    'C:/xampp/htdocs/takivivu/takivivu/database/create_dia_diem_table.sql',
    'C:/xampp/htdocs/takivivu/database/create_missing_tables.sql',
    'C:/xampp/htdocs/takivivu/database/migrations_20260111_fixed.sql'
];

foreach ($sqlFiles as $sqlFile) {
    if (!file_exists($sqlFile)) {
        echo "Skipping missing file: $sqlFile\n";
        continue;
    }
    
    echo "Executing: " . basename($sqlFile) . "\n";
    
    $sql = file_get_contents($sqlFile);
    
    // Use multi_query to execute all statements
    if (mysqli_multi_query($conn, $sql)) {
        // Process all results
        do {
            if ($result = mysqli_store_result($conn)) {
                // Display any result messages
                while ($row = mysqli_fetch_assoc($result)) {
                    foreach ($row as $key => $value) {
                        echo "  $key: $value\n";
                    }
                }
                mysqli_free_result($result);
            }
            
            $error = mysqli_error($conn);
            if ($error && strpos($error, 'Duplicate entry') === false) {
                echo "  Warning: " . $error . "\n";
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        
        echo "  ✓ Completed\n\n";
    } else {
        $error = mysqli_error($conn);
        if (strpos($error, 'Duplicate entry') === false) {
            echo "  ✗ Error: " . $error . "\n\n";
        } else {
            echo "  ✓ Skipped (already exists)\n\n";
        }
    }
}

echo "\n=================================\n";
echo "All database setup completed!\n";
echo "=================================\n";

mysqli_close($conn);
?>
