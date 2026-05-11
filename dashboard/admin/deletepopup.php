<?php
include 'connection.php';



if(isset($_GET['delete'])){
	$id=$_GET['delete'];

	$query="DELETE FROM popup WHERE id= ?";
	$stmt=$con->prepare($query);
	$stmt->bind_param("i",$id);
	$stmt->execute();

	header('location: viewpopup.php');
	
}

?>