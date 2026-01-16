<?php
require_once 'config/db.php';

// Kiểm tra cấu trúc bảng tour
$result = mysqli_query($conn, "DESCRIBE tour");

echo "<h2>Schema của bảng 'tour':</h2>";
echo "<pre>";
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}
echo "</pre>";
?>
