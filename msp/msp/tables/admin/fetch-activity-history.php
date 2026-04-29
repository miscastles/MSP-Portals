<?php
// Include DB connection
require_once __DIR__ . '/../../../../DB/connection.php';

// Fetch data from activity_history table, ordered by date_time descending (newest first)
$query = "SELECT login_id, name, role, activity, date_time FROM activity_history ORDER BY date_time DESC";
$result = $mysqli->query($query);

$activities = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
}

// Return data as JSON
echo json_encode($activities);
?>