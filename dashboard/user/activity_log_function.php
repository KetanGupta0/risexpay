<?php 

include'connection.php';

$user_id = $_SESSION['id'];
 
date_default_timezone_set('Asia/Kolkata');

// Function to get the current date and time
function getCurrentDateTime() {
    return date('d-m-Y h:i:s A');
}

function getDeviceType() {
    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false) {
        return 'Mobile';
    } elseif (strpos($user_agent, 'Tablet') !== false || strpos($user_agent, 'iPad') !== false) {
        return 'Tablet';
    } else {
        return 'Desktop';
    }
}


// Check if the user is logged in
if (isset($_SESSION['uname']) && !isset($_SESSION['logged_in'])) {
    // Set a flag to indicate that the user is now logged in
    $_SESSION['logged_in'] = true;

    // Assuming you have a database connection, modify the following query accordingly
    $result = $conn->query("SELECT MAX(entry_id) AS max_id FROM activity_log");
    $row = $result->fetch_assoc();
    $slnoCount = ($row['max_id']) ? $row['max_id'] + 1 : 1;

    // Update the session with the new entry_id
    $_SESSION['entry_id'] = $slnoCount;

    // Get the user's activity log from the session
    $activityLog = isset($_SESSION['activity_log']) ? $_SESSION['activity_log'] : array();

    // Get the device's IP address
    $deviceIP = isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : '';

    // Add the current login to the activity log with the correct 'id'
    $activityLog[] = array(
        'entry_id' => $slnoCount,
        'date' => date('d-m-Y'),
        'login_time' => getCurrentDateTime(),
        'deviceType' =>getDeviceType(),
    );

    // Update the session with the new activity log
    $_SESSION['activity_log'] = $activityLog;

    // Store login time in the database
    $date = date('d-m-Y');
    $entry_time = date('h:i:s A');
    // Get the device type
    $deviceType = getDeviceType();

    // Assuming you have a database connection, modify the following query accordingly
    $conn->query("INSERT INTO activity_log (usr_id, entry_id, datee, entry_time,deviceType) VALUES ('$user_id','$slnoCount', '$date', '$entry_time','$deviceType')");
}

?>