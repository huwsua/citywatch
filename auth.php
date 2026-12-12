<?php
session_start();
require_once("DBconnect.php");

if (!isset($_SESSION["UserID"])) {
    header("Location: index.php");
    exit();
}

function addNotification($conn, $userID, $message, $reportID) {
    $result = mysqli_query($conn, "SELECT MAX(NotificationNo) AS last FROM NOTIFICATION WHERE UserID = $userID");
    $row = mysqli_fetch_assoc($result);
    $number = $row["last"] + 1;

    $message = mysqli_real_escape_string($conn, $message);
    $actorID = $_SESSION["UserID"];

    mysqli_query($conn, "INSERT INTO NOTIFICATION (UserID, NotificationNo, Reason, ActorID, ReportID)
                         VALUES ($userID, $number, '$message', $actorID, $reportID)");
}
?>
