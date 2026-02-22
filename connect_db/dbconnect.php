<?php

	$username = "root";
	$password = "";
	$host = "localhost";
	$dbname = "mfa";
	
$conn = mysqli_connect($host,$username,$password,$dbname);
		if (!$conn) {
			die(mysqli_connect_error());
		}
	
?>