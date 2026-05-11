<?php
include "connection.php";
$id = $_GET['id'];
$con->query("DELETE FROM user_commission_rules WHERE id=$id");
echo "<script>alert('Rule deleted');window.location='view_user_commission.php';</script>";
