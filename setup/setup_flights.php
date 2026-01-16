<?php
$host = 'localhost';
$user = 'root';
$pass = '123456';
$dbname = 'takivivu';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = file_get_contents(__DIR__ . '/database/flights_booking_schema.sql');

if (!mysqli_multi_query($conn, $sql)) {
    echo "Error: " . mysqli_error($conn);
} else {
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
    
    echo "\nSetup flights booking schema completed!\n";
}

mysqli_close($conn);
?>
