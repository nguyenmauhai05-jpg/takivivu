<?php
/**
 * Transfers Module Router
 * Routes to the appropriate transfer page
 */

$page = isset($_GET['page']) ? $_GET['page'] : 'transfer';

$allowed_pages = ['transfer'];

if (in_array($page, $allowed_pages)) {
    include $page . '.php';
} else {
    include 'transfer.php';
}
