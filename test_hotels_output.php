<?php
// Test file to check hotels.php output
ob_start();
include 'modules/core/hotels/hotels.php';
$output = ob_get_clean();

echo "=== OUTPUT ANALYSIS ===\n";
echo "Total length: " . strlen($output) . " bytes\n";
echo "First 500 characters:\n";
echo substr($output, 0, 500) . "\n";
echo "\n=== CHECKING FOR ISSUES ===\n";

// Check if starts with DOCTYPE
if (strpos($output, '<!DOCTYPE') === 0) {
    echo "✓ Output starts with DOCTYPE (GOOD)\n";
} else {
    echo "✗ Output does NOT start with DOCTYPE (BAD)\n";
    echo "First 100 bytes (raw): \n";
    for ($i = 0; $i < min(100, strlen($output)); $i++) {
        $char = $output[$i];
        $ord = ord($char);
        if ($ord < 32 || $ord > 126) {
            echo "[0x" . dechex($ord) . "]";
        } else {
            echo $char;
        }
    }
    echo "\n";
}
