
<?php



define('DB_HOST', 'localhost');
define('DB_USER', 'u371428682_risexpay');
define('DB_PASS', 'a3G&t@U&');
define('DB_NAME', 'u371428682_risexpay');


define('API_KEY', 'lXZhmSxVBaTWV_seWxmcjjVgBS98TzGg');
define('SECRET_KEY', 'LaXypjjf2_5eviRwJ30TkVmIpRZ1OcSLFTQjY1iA2uRT2MRNtzaXiSrOeOgTU7hfcDBj_Q6D4ogPWKWGcLBCIKgYiGNmVEVEe_LJFfVLAkHemdb4NcadW3SASfcLUCZC_Ssr52y3bhggKdZfCtCFQxpaHDopDuRCxvFVNzy9jTNuWg0SzkZIC3fDqABfSAET6axLpPt6Sgp7lrzr2Pc0vZGrZM4FCcFo8GR_MY1e4SNPg5VbGjoGKGTdSfqf4FF');



$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Error check
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>