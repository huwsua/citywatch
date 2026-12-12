<?php
require_once("auth.php");

$userID = $_SESSION["UserID"];
mysqli_query($conn, "UPDATE NOTIFICATION SET IsRead = 1 WHERE UserID = $userID");

header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "home.php"));
?>
