<?php
$host = "localhost";
$user = "root";
$pass = "123456";
$dbname = "takivivu";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sqlFile = __DIR__ . '/database/create_dia_diem_table.sql';

if (!file_exists($sqlFile)) {
    die("SQL file not found: $sqlFile\n");
}

$sql = file_get_contents($sqlFile);

if (mysqli_multi_query($conn, $sql)) {
    echo "Setting up dia_diem table...\n";
    
    do {
        if ($result = mysqli_store_result($conn)) {
            while ($row = mysqli_fetch_assoc($result)) {
                foreach ($row as $key => $value) {
                    echo "$key: $value\n";
                }
            }
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    
    echo "\n✓ Setup completed!\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}

mysqli_close($conn);
?>
