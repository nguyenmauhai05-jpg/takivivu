<?php
$host = "localhost";
$user = "root";
$pass = "123456";
$dbname = "takivivu";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "=================================\n";
echo "Database: takivivu\n";
echo "=================================\n\n";

// Get all tables
$result = mysqli_query($conn, "SHOW TABLES");
$tables = [];

while ($row = mysqli_fetch_array($result)) {
    $tables[] = $row[0];
}

echo "Total tables: " . count($tables) . "\n\n";

foreach ($tables as $table) {
    $countResult = mysqli_query($conn, "SELECT COUNT(*) as count FROM `$table`");
    $count = mysqli_fetch_assoc($countResult)['count'];
    echo sprintf("%-30s %s rows\n", $table, $count);
}

echo "\n=================================\n";
echo "Checking dia_diem table for airports:\n";
echo "=================================\n";

$airports = mysqli_query($conn, "SELECT id_dia_diem, ten_dia_diem, ma_san_bay FROM dia_diem WHERE loai_dia_diem = 'SAN_BAY' LIMIT 5");

if ($airports) {
    while ($row = mysqli_fetch_assoc($airports)) {
        echo sprintf("ID: %d | %s | Code: %s\n", $row['id_dia_diem'], $row['ten_dia_diem'], $row['ma_san_bay']);
    }
}

mysqli_close($conn);
?>
