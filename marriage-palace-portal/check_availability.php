<?php
/**
 * Sehnayi.com - Booking Availability Engine
 * Simulates backend query handling for open dates and customer data capture.
 */

// Simulation Configuration
$db_host = "localhost";
$db_user = "portal_user";
$db_pass = "secure_password";
$db_name = "booking_db";

// Capture and sanitize input safely
$requested_date = isset($_GET['booking_date']) ? htmlspecialchars($_GET['booking_date']) : date('Y-m-d');

echo "<h3>Querying Booking Logs for Date: " . $requested_date . " ...</h3>";

// Simulated Backend Query Engine Execution Flow
$available = true; 
$simulated_booked_dates = ['2026-08-15', '2026-09-20', '2026-12-31'];

if (in_array($requested_date, $simulated_booked_dates)) {
    $available = false;
}

// Emulate output routing
if ($available) {
    echo "<div class='status-success'>[SUCCESS] Selected date is available. Proceeding to intake reservation stream.</div>";
} else {
    echo "<div class='status-error'>[ALERT] Conflict Detected. Selected date is already reserved.</div>";
}
?>
