<?php
// Clean wrapper for hotels page
ob_end_clean(); // Clear any existing buffers
ob_start(); // Start fresh

require_once 'config/db.php';
require_once 'modules/core/hotels/hotels.php';

ob_end_flush(); // Send output
