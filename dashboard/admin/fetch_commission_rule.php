<?php
include "connection.php";
$id = $_POST['id'];
$r = $con->query("SELECT * FROM user_commission_rules WHERE id=$id")->fetch_assoc();
echo json_encode($r);
?>
