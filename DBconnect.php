<?php
$conn = mysqli_connect("localhost", "root", "", "CityWatch");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Dhaka");
?>
