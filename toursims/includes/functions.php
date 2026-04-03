<?php
// Function to sanitize user input
function sanitize($conn, $input) {
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($input))));
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to display alerts
function displayAlert() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
}

// Localization Setup
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
}

$allowed_langs = ['en', 'rw', 'fr', 'sw'];
$current_lang = isset($_SESSION['lang']) && in_array($_SESSION['lang'], $allowed_langs) ? $_SESSION['lang'] : 'en';

$current_lang = isset($_SESSION['lang']) && in_array($_SESSION['lang'], $allowed_langs) ? $_SESSION['lang'] : 'en';

include_once __DIR__ . "/../languages/{$current_lang}.php";

// SMS Notification (Mock Implementation)
function sendSMS($to, $message) {
    // In a real application, you would use Twilio or another SMS gateway API here.
    // Example Twilio Implementation:
    /*
    require_once '/path/to/twilio-php/src/Twilio/autoload.php';
    $sid    = "YOUR_TWILIO_ACCOUNT_SID";
    $token  = "YOUR_TWILIO_AUTH_TOKEN";
    $twilio = new Client($sid, $token);

    $twilio->messages->create(
        $to,
        array(
            "from" => "+15555555555",
            "body" => $message
        )
    );
    */
    
    // For now, we will simulate it by writing to a log file
    $log_file = __DIR__ . "/../sms_log.txt";
    $timestamp = date("Y-m-d H:i:s");
    $log_entry = "[$timestamp] SMS to $to: $message" . PHP_EOL;
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    
    return true;
}
