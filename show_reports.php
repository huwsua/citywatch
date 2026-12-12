<?php
require_once("auth.php");

$sql = "SELECT REPORT.*, AREA.Name AS AreaName, CATEGORY.Name AS CategoryName, CITY_ISSUE.Severity, ORGANIZATION.Name AS OrgName
        FROM REPORT
        JOIN AREA ON AREA.AreaID = REPORT.AreaID
        LEFT JOIN CITY_ISSUE ON CITY_ISSUE.ReportID = REPORT.ReportID
        LEFT JOIN CATEGORY ON CATEGORY.CategoryID = CITY_ISSUE.CategoryID
        LEFT JOIN ORGANIZATION ON ORGANIZATION.OrgID = REPORT.OrgID";

if ($_SESSION["Role"] == "Citizen") {
    $sql .= " WHERE REPORT.ReporterID = " . $_SESSION["UserID"];
} else {
    $sql .= " WHERE REPORT.OrgID = " . $_SESSION["OrgID"];
}

$sql .= " ORDER BY REPORT.ReportID DESC";
$reports = mysqli_query($conn, $sql);

require_once("header.php");
?>
    <main>
        <div class="box">
            <h1>Reports</h1>

            <div class="table_box">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Area</th>
                        <th>Address</th>
                        <th>Severity</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        <?php if ($_SESSION["Role"] == "Authority") { ?>
                            <th>Update</th>
                        <?php } ?>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($reports)) { ?>
                        <tr>
                            <td><?php echo $row["ReportID"]; ?></td>
                            <td>
                                <b><?php echo htmlspecialchars($row["Title"]); ?></b><br>
                                <small><?php echo htmlspecialchars($row["Description"] ?? ""); ?></small>
                            </td>
                            <td><?php echo $row["CategoryName"]; ?></td>
                            <td><?php echo $row["AreaName"]; ?></td>
                            <td><?php echo htmlspecialchars($row["AddressText"] ?? ""); ?></td>
                            <td><?php echo $row["Severity"]; ?></td>
                            <td><?php echo $row["OrgName"]; ?></td>
                            <td><?php echo $row["Status"]; ?></td>

                            <?php if ($_SESSION["Role"] == "Authority") { ?>
                                <td>
                                    <form action="update_status.php" method="post">
                                        <input type="hidden" name="report_id" value="<?php echo $row["ReportID"]; ?>">
                                        <select name="status">
                                            <option>Sending Help</option>
                                            <option>Under Review</option>
                                            <option>Resolved</option>
                                        </select>
                                        <input type="text" name="note" value="Sending help" maxlength="100">
                                        <input type="submit" value="Send">
                                    </form>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
