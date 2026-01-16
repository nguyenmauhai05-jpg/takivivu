<?php
// Clear PHP opcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ Opcache cleared successfully!<br>";
} else {
    echo "⚠️ Opcache not enabled.<br>";
}

// Clear realpath cache
clearstatcache(true);
echo "✅ Realpath cache cleared!<br>";

echo "<br>✅ All caches cleared. <a href='index.php?group=core&page=flights'>Go to Flights</a>";
?>
