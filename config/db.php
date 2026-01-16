<?php
// Suppress all errors and output
error_reporting(0);
ini_set('display_errors', 0);

$host = "localhost";
$user = "root";
$pass = "123456"; 
$dbname = "takivivu";


// Kết nối không chọn database trước
$conn = @mysqli_connect($host, $user, $pass, "");

if (!$conn) {
    // Silent fail - don't output errors
    $conn = null;
}

// Chọn database
if ($conn && !@mysqli_select_db($conn, $dbname)) {
    // Silent fail
    $conn = null;
}

if ($conn) {
    @mysqli_set_charset($conn, "utf8mb4");
}
?>