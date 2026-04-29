<?php
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

// Update advrentalpayment = monthlyterminal * monthly
$sql = "
    UPDATE citas
    SET advrentalpayment = monthlyterminal * monthly
    WHERE monthlyterminal = 750 
      AND monthly IN (12, 24)
";

if ($mysqli->query($sql) === TRUE) {
    echo "advrentalpayment updated successfully.";
    echo "<br>Affected rows: " . $mysqli->affected_rows;
} else {
    echo "Error updating records: " . $mysqli->error;
}

$mysqli->close();
?>
