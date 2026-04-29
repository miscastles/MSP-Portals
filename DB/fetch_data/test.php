<?php
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

try {
    // Call the stored procedure
    $sql = "CALL GetSOAData()";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows > 0) {
        // Fetch all results as associative array
        $results = $result->fetch_all(MYSQLI_ASSOC);
        
        // Define the JSON file path relative to document root
        $jsonFilePath = $_SERVER['DOCUMENT_ROOT'] . '/msp/DocGen/soa_data.json';
        
        // Create directory if it doesn't exist
        $directory = dirname($jsonFilePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        
        // Convert data to JSON with pretty print for readability
        $jsonData = json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        // Save JSON to file
        if (file_put_contents($jsonFilePath, $jsonData)) {
            echo "JSON file successfully created at: " . $jsonFilePath;
        } else {
            echo "Error: Could not create JSON file.";
        }
        
        // Free result set
        $result->free();
        
        // Clear any additional results from stored procedure
        while ($mysqli->more_results()) {
            $mysqli->next_result();
        }
    } else {
        echo "No records found or error in query.";
    }
} catch (mysqli_sql_exception $e) {
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "General error: " . $e->getMessage();
}

// Close connection
$mysqli->close();
?>