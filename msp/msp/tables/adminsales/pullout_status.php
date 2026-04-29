<?php
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/adminsales_access.php');

// Check if the ID parameter is set
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $citas_id = (int)$_GET['id'];

    // Fetch the logged-in user's ID and role from the login table
    if (isset($_SESSION['login_id'])) {
        $loginId = $_SESSION['login_id'];

        // Prepare the query to fetch the user details from the login table
        $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
        $stmt_user->bind_param("i", $loginId);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $user = $result_user->fetch_assoc();

        if ($user) {
            $userId = $user['login_id'];
            $userName = $user['fullname'];
            $userRole = $user['role'];
        } else {
            echo "User not found.";
            exit;
        }
    } else {
        echo "User not logged in.";
        exit;
    }

    try {
        // Prepare the update statement
        $stmt = $mysqli->prepare("
            UPDATE citas 
            SET 
                payment_status = 'PULLED OUT', 
                merchant_status = 'PULLED OUT', 
                installation_status = 'PULLED OUT', 
                remarks = 'Pulled Out'
            WHERE citas_id = ?
        ");

        $stmt->bind_param('i', $citas_id);

        // Execute the update
        if ($stmt->execute()) {
            // Check if any rows were affected
            if ($stmt->affected_rows > 0) {
                // Log the activity of pulling out
                $activity = "User $userName ($userRole) pulled out the record with citas_id: $citas_id";
                $stmt_activity = $mysqli->prepare("INSERT INTO activity_history (user_id, action, action_time) VALUES (?, ?, NOW())");
                $stmt_activity->bind_param("is", $userId, $activity);
                $stmt_activity->execute();

                // Success - redirect back with success message
                header("Location: " . $_SERVER['HTTP_REFERER'] . "?success=PULLED OUT");
                exit();
            } else {
                // No rows affected - record not found or no change
                header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=No changes made or record not found");
                exit();
            }
        } else {
            // Error in execution
            header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=Database error: " . urlencode($stmt->error));
            exit();
        }
    } catch (Exception $e) {
        // Exception handling
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=Exception: " . urlencode($e->getMessage()));
        exit();
    }
} else {
    // No ID parameter provided
    header("Location: " . $_SERVER['HTTP_REFERER'] . "?error=No ID provided");
    exit();
}
