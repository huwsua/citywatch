<?php
require_once("auth.php");

if ($_SESSION["Role"] == "Authority" && isset($_POST["report_id"])) {
    $userID = $_SESSION["UserID"];
    $orgID = $_SESSION["OrgID"];
    $reportID = (int)$_POST["report_id"];

    $note = $_POST["note"];
    if ($note == "") {
        $note = $_POST["status"];
    }

    $result = mysqli_query($conn, "SELECT * FROM REPORT WHERE ReportID = $reportID AND OrgID = $orgID");
    $report = mysqli_fetch_assoc($result);

    if ($report) {
        $oldStatus = mysqli_real_escape_string($conn, $report["Status"]);
        $newStatus = mysqli_real_escape_string($conn, $_POST["status"]);
        $safeNote = mysqli_real_escape_string($conn, $note);

        mysqli_query($conn, "UPDATE REPORT SET Status = '$newStatus' WHERE ReportID = $reportID");

        $result = mysqli_query($conn, "SELECT MAX(HistoryNo) AS last FROM STATUS_HISTORY WHERE ReportID = $reportID");
        $row = mysqli_fetch_assoc($result);
        $number = $row["last"] + 1;

        mysqli_query($conn, "INSERT INTO STATUS_HISTORY (ReportID, HistoryNo, OldStatus, NewStatus, Note, ChangedByID)
                             VALUES ($reportID, $number, '$oldStatus', '$newStatus', '$safeNote', $userID)");

        $message = $_SESSION["OrgName"] . ": " . $note . " (" . $report["Title"] . ")";
        addNotification($conn, $report["ReporterID"], $message, $reportID);
    }
}

header("Location: show_reports.php");
?>
