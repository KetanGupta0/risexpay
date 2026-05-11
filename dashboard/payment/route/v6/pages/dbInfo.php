<?php
error_reporting(0);
date_default_timezone_set('Asia/Kolkata');

function connect_database() {
	$fetchType = "array";
	$dbHost = "localhost";
	$dbLogin = "u498427281_pgbharat";
	$dbPwd = "Yt$9WLk05";
	$dbName = "u498427281_pgbharat";
	$con = mysqli_connect($dbHost, $dbLogin, $dbPwd, $dbName);
	if (!$con) {
		die("Database Connection failed: " . mysqli_connect_errno());
	}
	return ($con);
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'u498427281_pgbharat');
define('DB_PASSWORD', 'Yt$9WLk05');
define('DB_NAME', 'u498427281_pgbharat');
?>