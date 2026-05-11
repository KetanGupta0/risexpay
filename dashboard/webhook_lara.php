<?php
// Set content type for the response
header('Content-Type: application/json');

// Read the raw POST data from the request
$rawData = file_get_contents('php://input');

// Decode JSON data into a PHP array
$data = json_decode($rawData, true);

// // Convert the array into a string format for saving to the file
// $formattedData = print_r($data, true);

// // Save the formatted data to the file
file_put_contents('rawdata.txt', $formattedData);
?>