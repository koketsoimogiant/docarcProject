<?php
	$db_name = "it_dev";    // name of the database
	$mysql_username = "root";   //usually it is "root"
	$mysql_password = "";   //usually it is "" (empty string)
	$server_name = "localhost";    //host or server name
	$conn = mysqli_connect($server_name,$mysql_username,$mysql_password,$db_name);
?>