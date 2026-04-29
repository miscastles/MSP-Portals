<?php
// File: utils.php
// Place this in your includes folder and include it wherever needed

// Set debug mode: true = log enabled, false = disabled
$DEBUG_MODE = true;

// Path to the debug log file
$DEBUG_LOG_FILE = 'C:\\xampp\\htdocs\\msp\\logs\\query_debug.log';

/**
 * Logs a message to a debug file with timestamp.
 * 
 * @param string $message The message to log
 * @param bool|null $override Optional: override global debug mode
 * @return void
 */
function debugLog(string $message, ?bool $override = null): void
{
    global $DEBUG_MODE, $DEBUG_LOG_FILE;

    $active = $DEBUG_MODE;
    if ($override !== null) {
        $active = $override;
    }

    if ($active) {
        $time = date('Y-m-d H:i:s');
        $logMessage = "[$time] $message" . PHP_EOL;

        // Make sure directory exists
        $logDir = dirname($DEBUG_LOG_FILE);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        file_put_contents($DEBUG_LOG_FILE, $logMessage, FILE_APPEND);
    }
}

function formatDateOrToday($date) {
    if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return date('Y-m-d');
    }

    $timestamp = strtotime($date);
    return $timestamp ? date('Y-m-d', $timestamp) : date('Y-m-d');
}

function getCurrentYear() {
    return date('Y');
}

function getCurrentDateTime() {
    return date('Y-m-d H:i:s'); // YYYY-MM-DD HH:MM:SS
}

function getCurrentDate() {
    return date('Y-m-d'); // YYYY-MM-DD
}

function getCurrentTime() {
    return date('H:i:s'); // HH:MM:SS
}
