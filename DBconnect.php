<?php
$servername = "localhost";
$username = "root"; // mysql -u root -p
$password = "";
$dbname = "citywatch";

$conn = new mysqli($servername, $username, $password);

if($conn->connect_error) 
{
	die("YOU failed in your connection: " . $conn->connect_error);  // die prints then kills the process
}
else 
{
	echo ""; // echo simply prints
	mysqli_select_db($conn, $dbname);
}

 
?>