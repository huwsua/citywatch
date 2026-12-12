<?php
require_once("auth.php");

if ($_SESSION["Role"] != "Citizen") {
    header("Location: show_reports.php");
    exit();
}

if (isset($_POST["title"])) {
    $userID = $_SESSION["UserID"];
    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $incident = mysqli_real_escape_string($conn, $_POST["incident"]);
    $severity = mysqli_real_escape_string($conn, $_POST["severity"]);
    $categoryID = (int)$_POST["category"];
    $areaID = (int)$_POST["area"];

    $result = mysqli_query($conn, "SELECT * FROM AREA WHERE AreaID = $areaID");
    $area = mysqli_fetch_assoc($result);
    $latitude = $area["CenterLatitude"];
    $longitude = $area["CenterLongitude"];

    $result = mysqli_query($conn, "SELECT CATEGORY.Name, ISSUE_CATEGORY.ResponsibleDepartmentType
                                   FROM CATEGORY
                                   JOIN ISSUE_CATEGORY ON ISSUE_CATEGORY.CategoryID = CATEGORY.CategoryID
                                   WHERE CATEGORY.CategoryID = $categoryID");
    $category = mysqli_fetch_assoc($result);
    $type = $category["ResponsibleDepartmentType"];

    $result = mysqli_query($conn, "SELECT * FROM ORGANIZATION WHERE Type = '$type'");
    $org = mysqli_fetch_assoc($result);
    $orgID = $org["OrgID"];

    mysqli_query($conn, "INSERT INTO REPORT (Title, Description, IncidentDateTime, Latitude, Longitude, AddressText, Status, ReporterID, AreaID, OrgID, AssignedAt)
                         VALUES ('$title', '$description', '$incident', $latitude, $longitude, '$address', 'Reported', $userID, $areaID, $orgID, NOW())");
    $reportID = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO CITY_ISSUE (ReportID, Severity, CategoryID)
                         VALUES ($reportID, '$severity', $categoryID)");

    $note = mysqli_real_escape_string($conn, "Assigned to " . $org["Name"]);
    mysqli_query($conn, "INSERT INTO STATUS_HISTORY (ReportID, HistoryNo, NewStatus, Note, ChangedByID)
                         VALUES ($reportID, 1, 'Reported', '$note', $userID)");

    $message = "New " . $category["Name"] . " report in " . $area["Name"] . ": " . $_POST["title"];
    $reps = mysqli_query($conn, "SELECT UserID FROM AUTHORITY_REP WHERE OrgID = $orgID");
    while ($rep = mysqli_fetch_assoc($reps)) {
        addNotification($conn, $rep["UserID"], $message, $reportID);
    }

    header("Location: show_reports.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT CATEGORY.CategoryID, CATEGORY.Name
                                   FROM CATEGORY
                                   JOIN ISSUE_CATEGORY ON ISSUE_CATEGORY.CategoryID = CATEGORY.CategoryID
                                   ORDER BY CATEGORY.CategoryID");
$areas = mysqli_query($conn, "SELECT * FROM AREA ORDER BY AreaID");

require_once("header.php");
?>
    <main>
        <div class="box medium">
            <h1>Make Report</h1>

            <form action="create_report.php" method="post">
                <label>Title</label>
                <input type="text" name="title" maxlength="100" required>

                <label>Description</label>
                <textarea name="description" rows="3"></textarea>

                <label>Category</label>
                <select name="category">
                    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?php echo $c["CategoryID"]; ?>"><?php echo $c["Name"]; ?></option>
                    <?php } ?>
                </select>

                <label>Area</label>
                <select name="area">
                    <?php while ($a = mysqli_fetch_assoc($areas)) { ?>
                        <option value="<?php echo $a["AreaID"]; ?>"><?php echo $a["Name"]; ?></option>
                    <?php } ?>
                </select>

                <label>Address</label>
                <input type="text" name="address" maxlength="255">

                <label>Severity</label>
                <select name="severity">
                    <option>Low</option>
                    <option>Medium</option>
                    <option selected>High</option>
                </select>

                <label>Date and time</label>
                <input type="datetime-local" name="incident" value="<?php echo date("Y-m-d\TH:i"); ?>" required>

                <input type="submit" value="Submit">
            </form>
        </div>
    </main>
</body>
</html>
