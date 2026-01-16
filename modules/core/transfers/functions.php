<?php
/**
 * TRANSFERS MODULE - FUNCTIONS (Công năng)
 */

function transfers_getVehicleTypes() {
    global $TRANSFERS_VEHICLE_TYPES;
    return $TRANSFERS_VEHICLE_TYPES;
}

function transfers_getVehicleInfo($type) {
    global $TRANSFERS_VEHICLE_TYPES;
    return $TRANSFERS_VEHICLE_TYPES[$type] ?? null;
}

function transfers_getBasePrice($type) {
    global $TRANSFERS_BASE_PRICE;
    return $TRANSFERS_BASE_PRICE[$type] ?? 0;
}

function transfers_calculatePrice($type, $distance = 10) {
    $base = transfers_getBasePrice($type);
    $per_km = 5000;
    return $base + ($distance * $per_km);
}

function transfers_formatPrice($price) {
    return number_format((int)$price);
}
?>
