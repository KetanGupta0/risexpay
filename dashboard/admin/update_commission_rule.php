<?php
include "connection.php";

$id = $_POST['id'];
$min = $_POST['min_amt'];
$max = $_POST['max_amt'] ?: NULL;
$type = $_POST['type'];
$value = $_POST['value'];
$gst = $_POST['gst'];

$sql = "UPDATE user_commission_rules 
SET min_amt=?, max_amt=?, type=?, value=?, gst_percent=? WHERE id=?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ddsdsi", $min, $max, $type, $value, $gst, $id);
$stmt->execute();
echo "1";
?>
